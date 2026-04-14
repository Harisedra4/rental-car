<?php

namespace App\Security\Authenticator\Vendor;


use App\Entity\User\VendorUser;
use App\Entity\Vendor\Vendor;
use App\Repository\Vendor\VendorRepository;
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

class VendorAuthenticator extends AbstractFormLoginAuthenticator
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
     * @var VendorRepository $vendorRepository
     */
    private $vendorRepository;

    public function __construct(
        UrlGeneratorInterface $urlGenerator,
        CsrfTokenManagerInterface $csrfTokenManager,
        VendorRepository $vendorRepository
    ) {
        $this->urlGenerator     = $urlGenerator;
        $this->csrfTokenManager = $csrfTokenManager;
        $this->vendorRepository = $vendorRepository;
    }

    public function supports(Request $request)
    {
        return 'vendor_login' === $request->attributes->get('_route')
            && $request->isMethod('POST');
    }

    public function getCredentials(Request $request)
    {
        $credentials = [
            'vendor_code'   => $request->request->get('vendor_code'),
            'csrf_token'    => $request->request->get('_csrf_token'),
        ];

        $request->getSession()->set(
            Security::LAST_USERNAME,
            $credentials['vendor_code']
        );

        return $credentials;
    }

    public function getUser($credentials, UserProviderInterface $userProvider)
    {
        $token = new CsrfToken('authenticate', $credentials['csrf_token']);
        if (!$this->csrfTokenManager->isTokenValid($token)) {
            throw new InvalidCsrfTokenException();
        }

        $vendor = $this->vendorRepository->findOneBy(['code' => $credentials['vendor_code']]);

        if (is_null($vendor) || !$vendor instanceof Vendor) {
            throw new CustomUserMessageAuthenticationException('Vendor could not be found.');
        }

        return VendorUser::create(
            $credentials['vendor_code'],
            $vendor->getName()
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

        return new RedirectResponse($this->urlGenerator->generate('vendor_dashboard'));
    }

    protected function getLoginUrl()
    {
        return $this->urlGenerator->generate('vendor_login');
    }
}
