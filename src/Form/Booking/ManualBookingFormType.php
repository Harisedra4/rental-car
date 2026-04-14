<?php

namespace App\Form\Booking;

use App\Constant\BookingStatus;
use App\Entity\Booking\Billing;
use App\Entity\Booking\ManualBooking;
use App\Entity\Partner\Partner;
use App\Entity\Vehicle\Vehicle;
use App\Service\Booking\BillingDefaultItemsInitializer;
use App\Service\Booking\MergedBookingService;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ManualBookingFormType extends AbstractType
{

    /**
     * @var EntityManagerInterface
     */
    private $em;

    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var BillingDefaultItemsInitializer
     */
    private $billingDefaultItemsInitializer;

    public function __construct(
        ManagerRegistry $registry,
        MergedBookingService $mergedBookingService,
        BillingDefaultItemsInitializer $billingDefaultItemsInitializer
    ) {
        $this->em = $registry->getManager('wp'); // Récupère l'Entity Manager "wp"
        $this->mergedBookingService = $mergedBookingService;
        $this->billingDefaultItemsInitializer = $billingDefaultItemsInitializer;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $modelChoices = $this->em->getRepository(IdriveCarRentalItems::class)->findAll();

        $builder
            ->add('reference', TextType::class, [
                'label' => 'Reference',
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Reference',
                    'class' => 'form-control'
                ]
            ])
            ->add('renter', RenterType::class, [
                'label' => 'Renter Details',
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('bookedDate', DateType::class, [
                'label' => 'Booked Date',
                'required' => false,
                'widget' => 'single_text',
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Booked Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('pickupDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Pickup Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('pickupLocation', TextType::class, [
                'required' => false,
                'label' => 'Pickup Location',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Pickup Location',
                    'class' => 'form-control'
                ]
            ])
            ->add('returnDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Return Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('returnLocation', TextType::class, [
                'required' => false,
                'label' => 'Return Location',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Return Location',
                    'class' => 'form-control'
                ]
            ])
            ->add('car', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(function (IdriveCarRentalItems $model) {
                        return sprintf('%s - %s', $model->getManufacturer()->getManufacturerTitle(), $model->getModelName());
                    }, $modelChoices),
                    array_map(function (IdriveCarRentalItems $model) {
                        return $model->getItemId();
                    }, $modelChoices)
                ),
                'required' => true,
                'label' => 'Vehicle Type',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Vehicle Type',
                    'class' => 'form-control select2'
                ]
            ])
            ->add('partner', EntityType::class, [
                'class' => Partner::class,
                'choice_label' => 'corporateName',
                'required' => false,
                'label' => 'Rental Car Partner',
                'placeholder' => 'Select a partner',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control select2'
                ]
            ])
            ->add('flight', TextType::class, [
                'required' => false,
                'label' => 'Flight',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Flight',
                    'class' => 'form-control'
                ]
            ])
//            ->add('supplierRatePerDay', NumberType::class, [
//                'required' => false,
//                'label' => 'Supplier Rate / Day',
//                'html5' => true,
//                'scale' => 2,
//                'label_attr' => [
//                    'class' => 'col-sm-3 control-label'
//                ],
//                'attr' => [
//                    'class' => 'form-control'
//                ]
//            ])
//            ->add('supplierPayoutTotal', NumberType::class, [
//                'required' => false,
//                'label' => 'Supplier Payout Total',
//                'html5' => true,
//                'scale' => 2,
//                'label_attr' => [
//                    'class' => 'col-sm-3 control-label'
//                ],
//                'attr' => [
//                    'class' => 'form-control'
//                ]
//            ])
//            ->add('supplierPayoutNet', NumberType::class, [
//                'required' => false,
//                'label' => 'Supplier Payout Net',
//                'html5' => true,
//                'scale' => 2,
//                'label_attr' => [
//                    'class' => 'col-sm-3 control-label'
//                ],
//                'attr' => [
//                    'class' => 'form-control'
//                ]
//            ])
            ->add('billing', BillingType::class, [
                'label' => false,
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control'
                ]
            ]);

        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            $booking = $event->getData();
            if (!$booking instanceof ManualBooking) {
                return;
            }
            if (!$booking->getBilling()) {
                $booking->setBilling(new Billing());
            }
            $billing = $booking->getBilling();
            $this->billingDefaultItemsInitializer->initialize($billing);
            if (null === $billing->getId()) {
                $this->applyDefaultPaymentAndFeePercents($billing);
            }
        }, 512);

        // Add event listener to disable pickupDate and pickupLocation when checked out
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            /** @var ManualBooking|null $booking */
            $booking = $event->getData();
            $form = $event->getForm();

            if (!$booking || !$booking->getReference()) {
                return;
            }
            $bookingInfo = $this->mergedBookingService->getBookingInfo($booking->getReference());

            // Check if booking is checked out or checked in
            $bookingStatus = $booking->getBookingStatus();
            $isCheckedOut = $bookingInfo->isReadyForCheckIn() || $bookingStatus && in_array($bookingStatus->getStatus(), [BookingStatus::STATUS_CHECKED_OUT, BookingStatus::STATUS_CHECKED_IN]);

            if ($isCheckedOut) {
                // Disable pickupDate field
                $form->add('pickupDate', DateTimeType::class, [
                    'required' => true,
                    'widget' => 'single_text',
                    'html5' => true,
                    'disabled' => true,
                    'label_attr' => [
                        'class' => 'col-sm-3 control-label'
                    ],
                    'attr' => [
                        'placeholder' => 'Pickup Date',
                        'class' => 'form-control',
                        'readonly' => true,
                        'title' => 'This field cannot be modified because the vehicle has already been picked up by the customer'
                    ],
                    'help' => 'This field is disabled because the booking has been checked out'
                ]);

                // Disable pickupLocation field
                $form->add('pickupLocation', TextType::class, [
                    'required' => false,
                    'label' => 'Pickup Location',
                    'disabled' => true,
                    'label_attr' => [
                        'class' => 'col-sm-3 control-label'
                    ],
                    'attr' => [
                        'placeholder' => 'Pickup Location',
                        'class' => 'form-control',
                        'readonly' => true,
                        'title' => 'This field cannot be modified because the vehicle has already been picked up by the customer'
                    ],
                    'help' => 'This field is disabled because the booking has been checked out'
                ]);
            }
        });
    }

    private function applyDefaultPaymentAndFeePercents(Billing $billing): void
    {
        if (null === $billing->getDigiPlatformPercent()) {
            $billing->setDigiPlatformPercent(0.0);
        }
        if (null === $billing->getBrandFeePercent()) {
            $billing->setBrandFeePercent(0.0);
        }
        if (null === $billing->getPaymentModeCardPercent()) {
            $billing->setPaymentModeCardPercent(0.0);
        }
        if (null === $billing->getPaymentModeMobipaidPercent()) {
            $billing->setPaymentModeMobipaidPercent(0.0);
        }
        if (null === $billing->getPaymentModePayNowPercent()) {
            $billing->setPaymentModePayNowPercent(0.0);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ManualBooking::class,
        ]);
    }
}
