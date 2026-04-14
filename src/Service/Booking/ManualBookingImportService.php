<?php

namespace App\Service\Booking;

use App\Entity\Booking\Billing;
use App\Entity\Booking\BillingItemIdentifier;
use App\Entity\Booking\ManualBooking;
use App\Entity\Booking\Renter;
use App\Repository\Booking\ManualBookingRepository;
use App\Repository\Booking\RenterRepository;
use App\Wp\Entity\IdriveCarRentalItems;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ManualBookingImportService
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var ManualBookingRepository
     */
    private $manualBookingRepository;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var ContainerInterface
     */
    private $container;

    /**
     * @var RenterRepository
     */
    private $renterRepository;
    /**
     * @var ManagerRegistry
     */
    private $registry;

    /**
     * @var BillingDefaultItemsInitializer
     */
    private $billingDefaultItemsInitializer;

    /**
     * @var BillingItemDerivedAmountsCalculator
     */
    private $billingItemDerivedAmountsCalculator;

    public function __construct(
        EntityManagerInterface $entityManager,
        ManualBookingRepository $manualBookingRepository,
        RenterRepository $renterRepository,
        LoggerInterface $logger,
        ContainerInterface $container,
        ManagerRegistry $registry,
        BillingDefaultItemsInitializer $billingDefaultItemsInitializer,
        BillingItemDerivedAmountsCalculator $billingItemDerivedAmountsCalculator
    ) {
        $this->entityManager = $entityManager;
        $this->manualBookingRepository = $manualBookingRepository;
        $this->logger = $logger;
        $this->container = $container;
        $this->renterRepository = $renterRepository;
        $this->registry = $registry;
        $this->billingDefaultItemsInitializer = $billingDefaultItemsInitializer;
        $this->billingItemDerivedAmountsCalculator = $billingItemDerivedAmountsCalculator;
    }

    /**
     * @param UploadedFile $file
     * @return array{success: int, errors: array}
     * @throws Exception
     */
    public function importFromCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getPathname(), 'r');
        if (!$handle) {
            throw new Exception('Unable to open CSV file');
        }

        $importedCount = 0;
        $errors = [];
        $rowNumber = 0;
        $headers = [];

        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            $rowNumber++;
            
            if ($rowNumber === 1) {
                // Trim whitespace and drop trailing empty header columns (if any)
                $headers = $this->rtrimEmptyColumns($data);
                array_walk($headers, function (&$value) {
                    if (is_string($value)) {
                        $value = trim($value);
                    }
                });
                continue;
            }

            // Trim whitespace and drop trailing empty values, then align to header count
            $data = $this->rtrimEmptyColumns($data);
            array_walk($data, function (&$value) {
                if (is_string($value)) {
                    $value = trim($value);
                }
            });

            // If the row has more columns because of trailing separators, slice to headers
            if (count($data) > count($headers)) {
                $data = array_slice($data, 0, count($headers));
            }

            // If after cleanup the row has fewer columns than headers, pad with empty strings
            if (count($data) < count($headers)) {
                $data = array_pad($data, count($headers), '');
            }

            try {
                $this->createManualBookingFromCsvRow($data, $headers);
                $importedCount++;
            } catch (Exception $e) {
                $errorMessage = "Row $rowNumber: " . $e->getMessage();
                $errors[] = $errorMessage;
                $this->logger->error($errorMessage);
            }
        }

        fclose($handle);
        
        if ($importedCount > 0) {
            $this->entityManager->flush();
        }

        return [
            'success' => $importedCount,
            'errors' => $errors
        ];
    }

    /**
     * Remove trailing empty values from a CSV row/headers array.
     *
     * @param array $columns
     * @return array
     */
    private function rtrimEmptyColumns(array $columns): array
    {
        // Pop elements that are empty strings or null at the end (caused by trailing separators)
        while (!empty($columns)) {
            $last = end($columns);
            if ($last === '' || $last === null) {
                array_pop($columns);
                continue;
            }
            break;
        }

        return $columns;
    }

    /**
     * @param array $data
     * @param array $headers
     * @throws Exception
     */
    private function createManualBookingFromCsvRow(array $data, array $headers): void
    {
        $rowData = array_combine($headers, $data);
        
        $requiredFields = ['reference', 'renter_email', 'pickup_date', 'pickup_location', 'return_date', 'return_location', 'vehicle_type'];
        foreach ($requiredFields as $field) {
            if (empty($rowData[$field])) {
                throw new Exception("Field '$field' is required");
            }
            $this->validateField($field, $rowData[$field]);
        }

        $existingBooking = $this->manualBookingRepository->findOneBy(['reference' => $rowData['reference']]);
        if ($existingBooking) {
            throw new Exception("Reference '{$rowData['reference']}' already exists");
        }

        $renter = $this->renterRepository->findOneBy(['email' => $rowData['renter_email']]);
        if (!$renter) {
            $renter = new Renter();
            $renter->setEmail($rowData['renter_email']);
            
            $this->entityManager->persist($renter);
            $this->entityManager->flush();
        }

        $renter->setSurname($rowData['renter_surname'] ?? null)
            ->setOtherName($rowData['renter_other_name'] ?? null)
            ->setStreet($rowData['renter_street'] ?? null)
            ->setCity($rowData['renter_city'] ?? null)
            ->setCountry($rowData['renter_country'] ?? null)
            ->setPhone($rowData['renter_phone'] ?? null);

        $manualBooking = new ManualBooking();
                $manualBooking->setReference($rowData['reference'])
            ->setRenter($renter)
            ->setPickupDate(\DateTime::createFromFormat('d/m/Y H:i', $rowData['pickup_date']))
            ->setPickupLocation($rowData['pickup_location'])
            ->setReturnDate(\DateTime::createFromFormat('d/m/Y H:i', $rowData['return_date']))
            ->setReturnLocation($rowData['return_location'])
            ->setBookedDate(\DateTime::createFromFormat('d/m/Y', $rowData['booked_date']) ?: new DateTime('now'))
            ->setCar($rowData['vehicle_type'] ?? null)
            ->setFlight($rowData['flight'] ?? null)
            ->setSupplierRatePerDay((float) $rowData['supplier_rate_per_day'] ?? 0)
            ->setSupplierPayoutTotal((float) $rowData['supplier_payout_total'] ?? 0)
            ->setSupplierPayoutNet((float) $rowData['supplier_payout_net'] ?? 0);

        if (isset($rowData['billing_days']) || isset($rowData['billing_rate_per_day'])) {
            $billing = $this->buildBillingFromImportRow($rowData);
            $manualBooking->setBilling($billing);
            $this->entityManager->persist($billing);
        }

        $this->entityManager->persist($manualBooking);
        $this->entityManager->persist($renter);
    }

    /**
     * @return string
     */
    public function generateTemplateContent(): string
    {
        $csvContent = 'reference;renter_email;renter_surname;renter_other_name;renter_street;renter_city;renter_country;renter_phone;pickup_date;pickup_location;return_date;return_location;vehicle_type;flight;booked_date;billing_days;billing_rate_per_day;billing_subtotal;billing_after_office_hours_unit;billing_after_office_hours_quantity;billing_additional_driver_unit;billing_additional_driver_quantity;billing_gps_unit;billing_gps_quantity;billing_baby_seat_unit;billing_baby_seat_quantity;billing_other_fees_unit;billing_other_fees_quantity;billing_extras_subtotal;billing_grand_total;billing_deposit_percentage;billing_deposit_amount;billing_payment_at_desk;billing_insurrance_deposit;supplier_rate_per_day;supplier_payout_total;supplier_payout_net
        ';

        $ref1 = $this->generateSimpleReference();
        $ref2 = $this->generateSimpleReference();

        $csvContent .= $ref1 . ';client@example.com;Smith;John;123 Main St;New York;USA;"\'+1234567890";15/01/2024 10:00;Airport Terminal 1;20/01/2024 18:00;Airport Terminal 1;1;AF123;10/01/2024;5;50.00;250.00;25.00;2;15.00;1;10.00;1;20.00;1;5.00;1;75.00;325.00;10;100.00;1;100.00;35.00;175.00;157.50
        ';
        $csvContent .= $ref2 . ';client2@example.com;Johnson;Jane;456 Oak Ave;Los Angeles;USA;"\'+1987654321";16/01/2024 09:00;City Center;18/01/2024 17:00;City Center;2;BA456;11/01/2024;2;75.00;150.00;25.00;1;15.00;1;10.00;1;20.00;1;5.00;1;75.00;225.00;10;100.00;1;100.00;45.00;90.00;81.00
        ';

        return $csvContent;
    }

    /**
     * Generate a simple reference in the format AAXXXX
     * Two uppercase letters followed by four digits.
     *
     * @return string
     * @throws Exception
     */
    private function generateSimpleReference(): string
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $firstLetter = $letters[random_int(0, 25)];
        $secondLetter = $letters[random_int(0, 25)];
        $digits = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        return $firstLetter . $secondLetter . $digits;
    }

    /**
     * @param array $rowData
     */
    private function buildBillingFromImportRow(array $rowData): Billing
    {
        $billing = new Billing();
        $this->billingDefaultItemsInitializer->initialize($billing);

        $g = function ($key, $default = null) use ($rowData) {
            if (!isset($rowData[$key]) || '' === $rowData[$key]) {
                return $default;
            }

            return $rowData[$key];
        };

        $rental = $billing->getItemByType(BillingItemIdentifier::RENTAL);
        $rental->setDays((int) $g('billing_days', 0));
        $rental->setQuantity(1);
        $rental->setUnitPrice(number_format((float) $g('billing_rate_per_day', 0), 2, '.', ''));
        $rental->setAmountCashMur(number_format((float) $g('billing_subtotal', 0), 2, '.', ''));

        $this->importFillQuantityUnitLine(
            $billing,
            BillingItemIdentifier::ODD_HOURS,
            $g('billing_after_office_hours_unit', 0),
            (int) $g('billing_after_office_hours_quantity', 0)
        );
        $this->importFillQuantityUnitLine(
            $billing,
            BillingItemIdentifier::ADDITIONAL_DRIVER,
            $g('billing_additional_driver_unit', 0),
            (int) $g('billing_additional_driver_quantity', 0)
        );
        $this->importFillQuantityUnitLine(
            $billing,
            BillingItemIdentifier::GPS,
            $g('billing_gps_unit', 0),
            (int) $g('billing_gps_quantity', 0)
        );
        $this->importFillQuantityUnitLine(
            $billing,
            BillingItemIdentifier::BABY_SEAT,
            $g('billing_baby_seat_unit', 0),
            (int) $g('billing_baby_seat_quantity', 0)
        );
        $this->importFillQuantityUnitLine(
            $billing,
            BillingItemIdentifier::OTHER,
            $g('billing_other_fees_unit', 0),
            (int) $g('billing_other_fees_quantity', 0)
        );

        $billing
            ->setRcfaFee((float) $g('billing_deposit_percentage', 0))
            ->setDepositAmount((float) $g('billing_deposit_amount', 0))
            ->setPaymentAtDesk((float) $g('billing_payment_at_desk', 0))
            ->setInsuranceDeposit((float) $g('billing_insurrance_deposit', 0));

        $billing
            ->setDigiPlatformPercent(0.0)
            ->setBrandFeePercent(0.0)
            ->setPaymentModeCardPercent(0.0)
            ->setPaymentModeMobipaidPercent(0.0)
            ->setPaymentModePayNowPercent(0.0);

        $this->billingItemDerivedAmountsCalculator->recalculateAll($billing);

        return $billing;
    }

    /**
     * @param string $itemType
     * @param mixed  $unit
     */
    private function importFillQuantityUnitLine(Billing $billing, $itemType, $unit, $quantity): void
    {
        $item = $billing->getItemByType($itemType);
        $u = (float) $unit;
        $item->setUnitPrice(number_format($u, 2, '.', ''));
        $item->setQuantity($quantity);
        $item->setAmountCashMur(number_format($u * $quantity, 2, '.', ''));
    }

    /**
     * @param UploadedFile $file
     * @return array{valid: bool, errors: array}
     */
    public function validateCsvFile(UploadedFile $file): array
    {
        $errors = [];

        if (!$file) {
            $errors[] = 'No file selected';
            return ['valid' => false, 'errors' => $errors];
        }

        if ($file->getClientMimeType() !== 'text/csv' && $file->getClientOriginalExtension() !== 'csv') {
            $errors[] = 'File must be in CSV format';
        }

        if ($file->getSize() > 10 * 1024 * 1024) { // 10MB
            $errors[] = 'File size must be less than 10MB';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Validate field based on its type
     *
     * @param string $field
     * @param string $value
     * @throws Exception
     */
    private function validateField(string $field, string $value): void
    {
        switch ($field) {
            case 'renter_email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception("Invalid email format for renter_email: $value");
                }
                break;
                
            case 'pickup_date':
            case 'return_date':
                if (!$this->isValidDateTime($value)) {
                    throw new Exception("Invalid date format for $field. Expected format: YYYY-MM-DD HH:MM");
                }
                break;
                
            case 'booked_date':
                if (!$this->isValidDate($value)) {
                    throw new Exception("Invalid date format for $field. Expected format: YYYY-MM-DD");
                }
                break;
                
            case 'reference':
                if (strlen($value) < 3) {
                    throw new Exception("Reference must be at least 3 characters long");
                }
                break;
                
            case 'vehicle_type':
                if (!empty($value) && !is_numeric($value)) {
                    throw new Exception("Vehicle type must be a valid numeric ID");
                }
                if (!empty($value)) {
                    $wpEntityManager = $this->registry->getManager('wp');
                    $vehicle = $wpEntityManager->getRepository(IdriveCarRentalItems::class)->findOneBy(['itemId' => $value]);
                    if (!$vehicle) {
                        throw new Exception("Vehicle type with ID '$value' does not exist");
                    }
                }
                break;
        }
    }

    /**
     * Check if string is valid date time format (DD/MM/YYYY HH:MM)
     *
     * @param string $dateTime
     * @return bool
     */
    private function isValidDateTime(string $dateTime): bool
    {
        $date = \DateTime::createFromFormat('d/m/Y H:i', $dateTime);
        return $date && $date->format('d/m/Y H:i') === $dateTime;
    }

    /**
     * Check if string is valid date format (DD/MM/YYYY)
     *
     * @param string $date
     * @return bool
     */
    private function isValidDate(string $date): bool
    {
        $dateObj = \DateTime::createFromFormat('d/m/Y', $date);
        return $dateObj && $dateObj->format('d/m/Y') === $date;
    }

    /**
     * @param string $type
     * @param string $message
     * @throws \LogicException
     */
    protected function addFlash(string $type, $message)
    {
        if (!$this->container->has('session')) {
            throw new \LogicException('You can not use the addFlash method if sessions are disabled. Enable them in "config/packages/framework.yaml".');
        }

        $this->container->get('session')->getFlashBag()->add($type, $message);
    }

}
