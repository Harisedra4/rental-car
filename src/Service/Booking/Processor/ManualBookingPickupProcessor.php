<?php

namespace App\Service\Booking\Processor;

use App\Entity\Driver\Driver;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use Doctrine\ORM\EntityManagerInterface;

class ManualBookingPickupProcessor implements BookingPickupProcessorInterface
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;


    public function __construct(
        EntityManagerInterface $entityManager
    ) {
        $this->entityManager = $entityManager;
    }

    public function supports(BookingInfo $booking): bool
    {
        return $booking instanceof ManualBookingInfo;
    }

    public function process(BookingInfo $booking, array $data): void
    {
        if (!$this->supports($booking)) {
            throw new \InvalidArgumentException('ManualBookingPickupProcessor only supports ManualBooking instances');
        }

        $bookingEntity = $booking->getCommonBooking();

        foreach ($bookingEntity->getDrivers() as $driver) {
            $this->entityManager->remove($driver);
        }

        $driver = $this->createDriver($data, 1);
        $this->entityManager->persist($driver);
        $driver->setBooking($bookingEntity);
        $bookingEntity->addDriver($driver);

        if ($this->hasDriverData($data, 2)) {
            $driverExtra = $this->createDriver($data, 2);
            $this->entityManager->persist($driverExtra);
            $driverExtra->setBooking($bookingEntity);
            $bookingEntity->addDriver($driverExtra);
        }

        $this->entityManager->flush();
        $this->entityManager->clear();
    }

    private function hasDriverData(array $data, int $driverNum): bool
    {
        $firstNameKey = sprintf('driver_%s_first_name', $driverNum);
        return !empty($data[$firstNameKey]);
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
            $driver->setLocalAddress($data[sprintf('driver_%s_local_address', $driverNum)] ?? null);
            $driver->setPassportNumber($data[sprintf('driver_%s_passport', $driverNum)] ?? null);
            $driver->setPassportExpiryMonth($data[sprintf('driver_%s_passport_expiry_month', $driverNum)] ?? null);
            $driver->setPassportExpiryYear($data[sprintf('driver_%s_passport_expiry_year', $driverNum)] ?? null);
        }

        return $driver;
    }
}