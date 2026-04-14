<?php

namespace App\Transformer\Driver;


use App\Entity\Driver\Driver;

class DriverTransformer
{
    public function toForm(int $index, Driver $driver): array
    {
        $driverData = [];

        $data_index = sprintf('driver_%s_', $index);

        $driverData[$data_index.'first_name'] = $driver->getFirstName();
        $driverData[$data_index.'last_name'] = $driver->getLastName();
        $driverData[$data_index.'permanent_address'] = $driver->getAddress();
        $driverData[$data_index.'city'] = $driver->getCity();
        $driverData[$data_index.'country'] = $driver->getCountry();
        $driverData[$data_index.'phone'] = $driver->getPhone();

        if (!empty($driver->getNicNumber())) {
            $driverData[$data_index.'nic'] = $driver->getNicNumber();
            $driverData[$data_index.'driving_license'] = $driver->getDrivingLicense();
        } else {
            $driverData[$data_index.'local_address'] = $driver->getLocalAddress();
            $driverData[$data_index.'passport'] = $driver->getPassportNumber();
            $driverData[$data_index.'passport_expiry_month'] = $driver->getPassportExpiryMonth();
            $driverData[$data_index.'passport_expiry_year'] = $driver->getPassportExpiryYear();
        }

        return $driverData;
    }
}