<?php

namespace App\Service\Booking;


use App\DTO\Booking\BookingDTO;
use App\Entity\Booking\Booking;
use App\Entity\Booking\ManualBooking;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Legacy\Transformer\Booking\BookingTransformer as BookingLegacyTransformer;
use App\Repository\Booking\BookingRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Legacy\Entity\Booking\Booking as LegacyBooking;
use App\Transformer\Driver\DriverTransformer;
use App\Transformer\Renter\RenterTransformer;
use League\Flysystem\FilesystemInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RetrieveBookingManager
{
    /**
     * @var BookingLegacyRepository $bookingLegacyRepository
     */
    protected $bookingLegacyRepository;

    /**
     * @var BookingRepository $bookingRepository
     */
    protected $bookingRepository;

    /**
     * @var ManualBookingRepository $manualBookingRepository
     */
    protected $manualBookingRepository;

    /**
     * @var BookingLegacyTransformer $bookingLegacyTransformer
     */
    protected $bookingLegacyTransformer;

    /**
     * @var DriverTransformer $driverTransformer
     */
    protected $driverTransformer;

    /**
     * @var RenterTransformer $renterTransformer
     */
    protected $renterTransformer;

    /**
     * @var FilesystemInterface $renterStorage
     */
    protected $renterStorage;

    public function __construct(
        BookingLegacyRepository $bookingLegacyRepository,
        BookingLegacyTransformer $bookingLegacyTransformer,
        BookingRepository $bookingRepository,
        ManualBookingRepository $manualBookingRepository,
        DriverTransformer $driverTransformer,
        RenterTransformer $renterTransformer,
        FilesystemInterface $renterStorage
    ) {
        $this->bookingLegacyRepository = $bookingLegacyRepository;
        $this->bookingLegacyTransformer = $bookingLegacyTransformer;
        $this->bookingRepository = $bookingRepository;
        $this->manualBookingRepository = $manualBookingRepository;
        $this->driverTransformer = $driverTransformer;
        $this->renterTransformer = $renterTransformer;
        $this->renterStorage = $renterStorage;
    }

    /**
     * Get Booking
     *
     * @param string $reference
     *
     * @return BookingDTO
     * @throws NotFoundHttpException
     */
    public function getBooking(string $reference): BookingDTO
    {
        /**
         * Find booking from legacy
         * @var LegacyBooking $bookingLegacy
         */
        $bookingLegacy = $this->bookingLegacyRepository->findBooking(
          $reference,
          'full'
        );

        if (!$bookingLegacy instanceof LegacyBooking) {
            throw new NotFoundHttpException(sprintf('Booking with reference %s not found', $reference));
        }

        /**
         * Find booking from crm
         */
        $booking = $this->bookingRepository->findOneBy([
          'reference' => $reference
        ]);

        $attachments = [];
        $attachments['driver1'] = $this->getAttachments($reference);
        if ($bookingLegacy->hasExtraDriver()) {
            $attachments['driver2'] = $this->getAttachments($reference, 2);
        }

        return BookingDTO::create(
            $bookingLegacy,
            $booking,
            $attachments
        );
    }

    /**
     * @param string $reference
     *
     * @return array [formData, booking]
     * @throws \Exception
     */
    public function getBookingForForm(string $reference): array
    {
        /**
         * Try to find booking from legacy first
         * @var LegacyBooking|null $bookingLegacy
         */
        $bookingLegacy = $this->bookingLegacyRepository->findBooking(
          $reference,
          'full'
        );

        if ($bookingLegacy instanceof LegacyBooking) {
            $bookingData = $this->bookingLegacyTransformer->toForm($bookingLegacy);

            $booking = $this->bookingRepository->findOneBy([
                'reference' => $reference
            ]);

            if ($booking) {
                foreach ($booking->getDrivers() as $index => $driver)
                {
                    $bookingData = array_merge(
                        $bookingData,
                        $this->driverTransformer->toForm(
                            ($index + 1),
                            $driver
                        )
                    );
                }
            }

            return [
                $bookingData,
                $bookingLegacy,
            ];
        }

        /**
         * If no legacy booking, try manual booking
         * @var ManualBooking|null $manualBooking
         */
        $manualBooking = $this->manualBookingRepository->findOneBy([
            'reference' => $reference
        ]);

        if (!$manualBooking instanceof ManualBooking) {
            throw new \Exception(sprintf('Booking for reference %s not found.', $reference));
        }

        $bookingData = [];
        if ($manualBooking->getRenter()) {
            $bookingData = $this->renterTransformer->toForm($manualBooking->getRenter());
        }

        $booking = $this->bookingRepository->findOneBy([
            'reference' => $reference
        ]);

        if ($booking) {
            foreach ($booking->getDrivers() as $index => $driver) {
                $bookingData = array_merge(
                    $bookingData,
                    $this->driverTransformer->toForm(
                        ($index + 1),
                        $driver
                    )
                );
            }
        }

        return [
            $bookingData,
            $manualBooking,
        ];
    }

    /**
     * @param string $reference
     *
     * @param int $driverNum
     * @return array
     */
    public function getAttachments(string $reference, int $driverNum = 1): array
    {
        $destinationPassport = sprintf('uploads/%s/driver/%s/%s', $reference, $driverNum, SaveBookingManager::UPLOAD_PASSPORT);
        $files = $this->renterStorage->listContents($destinationPassport);
        $passportFiles = array_map(function ($file) {
            return [
                'name' => $file['basename'],
                'path' => sprintf('/renter/%s', $file['path'])
            ];
        }, $files);

        $destinationPassport = sprintf('uploads/%s/driver/%s/%s', $reference, $driverNum, SaveBookingManager::UPLOAD_DRIVING_LISCENSE);
        $files = $this->renterStorage->listContents($destinationPassport);
        $liscenseFiles = array_map(function ($file) {
            return [
                'name' => $file['basename'],
                'path' => sprintf('/renter/%s', $file['path'])
            ];
        }, $files);

        return array_merge($passportFiles, $liscenseFiles);
    }
}
