<?php

namespace App\Service\Booking;


use App\Entity\Booking\Booking;
use App\Entity\Booking\ManualBooking;
use App\Entity\Driver\Driver;
use App\Entity\Interfacable\CommonRenterInfoInterface;
use App\Model\Booking\BookingInfo;
use App\Repository\Booking\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Legacy\Entity\Booking\Booking as LegacyBooking;
use League\Flysystem\FilesystemInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SaveBookingManager
{
    const UPLOAD_PASSPORT = 'passport';
    const UPLOAD_DRIVING_LISCENSE = 'driving_liscense';

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var BookingRepository $bookingRepository
     */
    protected $bookingRepository;

    /**
     * @var FilesystemInterface $renterStorage
     */
    protected $renterStorage;

    public function __construct(
        EntityManagerInterface $entityManager,
        BookingRepository $bookingRepository,
        FilesystemInterface $renterStorage
    ) {
        $this->entityManager = $entityManager;
        $this->bookingRepository = $bookingRepository;
        $this->renterStorage = $renterStorage;
    }

    public function savePickup(LegacyBooking $legacyBooking, array $data)
    {
        $booking = $this->bookingRepository->findOrCreateByReference($legacyBooking->getBookingReference()->getCode());

        foreach ($booking->getDrivers() as $driver) {
            $this->entityManager->remove($driver);
        }

        /**
         * Driver 1
         */
        $driver = $this->createDriver($data, 1);
        $this->entityManager->persist($driver);
        $driver->setBooking($booking);
        $booking->addDriver($driver);

        if ($legacyBooking->hasExtraDriver()) {
            $driverExtra = $this->createDriver($data, 2);
            $this->entityManager->persist($driverExtra);
            $driverExtra->setBooking($booking);
            $booking->addDriver($driverExtra);
        }

        $this->entityManager->flush();
        $this->entityManager->clear();
    }

    public function saveAttachments(string $bookingReference, UploadedFile $file, int $driverNum, string $type)
    {
        // Delete all existing files of this type for this driver to ensure only one file per type
        $typeDirectory = sprintf('uploads/%s/driver/%s/%s',
            $bookingReference,
            $driverNum,
            $type
        );

        // List and delete all existing files in this type directory
        if ($this->renterStorage->has($typeDirectory)) {
            $existingFiles = $this->renterStorage->listContents($typeDirectory);
            foreach ($existingFiles as $existingFile) {
                if ($existingFile['type'] === 'file') {
                    $this->renterStorage->delete($existingFile['path']);
                }
            }
        }

        // Upload the new file
        $destination = sprintf('%s/%s',
            $typeDirectory,
            $file->getClientOriginalName()
        );

        $stream = fopen($file->getRealPath(), 'r+');
        $this->renterStorage->writeStream($destination, $stream);
        fclose($stream);
    }

    private function createDriver(array $data, int $driverNum): Driver
    {
        $driver = new Driver();
        $driver->setFirstName($data[sprintf('driver_%s_first_name', $driverNum)]);
        $driver->setLastName($data[sprintf('driver_%s_last_name', $driverNum)]);
        $driver->setAddress($data[sprintf('driver_%s_permanent_address', $driverNum)]);
        $driver->setCity($data[sprintf('driver_%s_city', $driverNum)]);
        $driver->setCountry($data[sprintf('driver_%s_country', $driverNum)]);
        $driver->setPhone($data[sprintf('driver_%s_phone', $driverNum)]);

        if (!empty($data[sprintf('driver_%s_nic', $driverNum)])) {
            $driver->setNicNumber($data[sprintf('driver_%s_nic', $driverNum)]);
            $driver->setDrivingLicense($data[sprintf('driver_%s_driving_license', $driverNum)]);
        } else {
            $driver->setLocalAddress($data[sprintf('driver_%s_local_address', $driverNum)]);
            $driver->setPassportNumber($data[sprintf('driver_%s_passport', $driverNum)]);
            $driver->setPassportExpiryMonth($data[sprintf('driver_%s_passport_expiry_month', $driverNum)]);
            $driver->setPassportExpiryYear($data[sprintf('driver_%s_passport_expiry_year', $driverNum)]);
        }

        return $driver;
    }

    public static function createDriverFromRenter(CommonRenterInfoInterface $renterInfo): Driver
    {
        $driver = new Driver();
        $driver->setFirstName($renterInfo->getFirstName())
            ->setLastName($renterInfo->getLastName())
            ->setAddress($renterInfo->getStreet())
            ->setCity($renterInfo->getCity())
            ->setCountry($renterInfo->getCountry())
            ->setPhone($renterInfo->getPhone());

        return $driver;
    }
}
