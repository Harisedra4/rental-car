<?php

namespace App\Security\Authenticator\Renter;


use App\Entity\Booking\Renter as BookingRenter;
use App\Entity\User\RenterUser;
use App\Legacy\Entity\Renter\Renter;
use App\Legacy\Repository\Renter\RenterRepository;
use App\Repository\Booking\ManualBookingRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Security\Guard\Authenticator\AbstractFormLoginAuthenticator;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class RenterAuthenticator extends AbstractFormLoginAuthenticator
{
    use TargetPathTrait;

    /**
     * @var UrlGeneratorInterface $urlGenerator
     */
    private $urlGenerator;

    /**
     * @var CsrfTokenManagerInterface $csrfTokenManager
     */
    private $csrfTokenManager;

    /**
     * @var RenterRepository $renterRepository
     */
    private $renterRepository;

    /**
     * @var ManualBookingRepository $manualBookingRepository
     */
    private $manualBookingRepository;

    public function __construct(
        UrlGeneratorInterface $urlGenerator,
        CsrfTokenManagerInterface $csrfTokenManager,
        RenterRepository $renterRepository,
        ManualBookingRepository $manualBookingRepository
    ) {
        $this->urlGenerator     = $urlGenerator;
        $this->csrfTokenManager = $csrfTokenManager;
        $this->renterRepository = $renterRepository;
        $this->manualBookingRepository = $manualBookingRepository;
    }

    public function supports(Request $request)
    {
        return 'renter_login' === $request->attributes->get('_route')
            && $request->isMethod('POST');
    }

    public function getCredentials(Request $request)
    {
        $credentials = [
            'booking_ref'   => $request->request->get('booking_ref'),
            'last_name'     => $request->request->get('last_name'),
            'csrf_token'    => $request->request->get('_csrf_token'),
        ];

        $request->getSession()->set(
            Security::LAST_USERNAME,
            $credentials['booking_ref']
        );

        return $credentials;
    }

    public function getUser($credentials, UserProviderInterface $userProvider)
    {
        $token = new CsrfToken('authenticate', $credentials['csrf_token']);
        if (!$this->csrfTokenManager->isTokenValid($token)) {
            throw new InvalidCsrfTokenException();
        }

        $bookingReference = $credentials['booking_ref'];
        $renter = $this->renterRepository->findRenterByBookingReference($bookingReference);

        if ($renter instanceof Renter) {
            if (strtolower($renter->getLastName()) !== strtolower($credentials['last_name'])) {
                throw new CustomUserMessageAuthenticationException('Last name incorrect.');
            }

            return RenterUser::create(
                $renter->getId(),
                $renter->getTitle(),
                $renter->getLastName(),
                $renter->getEmail(),
                $bookingReference
            );
        }

        $manualBooking = $this->manualBookingRepository->findOneBy(['reference' => $bookingReference]);

        if (is_null($manualBooking) || !$manualBooking->getRenter() instanceof BookingRenter) {
            throw new CustomUserMessageAuthenticationException('Booking reference could not be found.');
        }

        $bookingRenter = $manualBooking->getRenter();

        if (strtolower($bookingRenter->getLastName() ?? '') !== strtolower($credentials['last_name'])) {
            throw new CustomUserMessageAuthenticationException('Last name incorrect.');
        }

        return RenterUser::create(
            $bookingRenter->getId(),
            '',
            trim($bookingRenter->getFullName()),
            $bookingRenter->getEmail() ?? '',
            $bookingReference
        );
    }

    public function checkCredentials($credentials, UserInterface $user)
    {
        return true;
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, $providerKey)
    {
        if ($targetPath = $this->getTargetPath($request->getSession(), $providerKey)) {
            return new RedirectResponse($targetPath);
        }

        return new RedirectResponse($this->urlGenerator->generate('renter_dashboard'));
    }

    protected function getLoginUrl()
    {
        return $this->urlGenerator->generate('renter_login');
    }
}
