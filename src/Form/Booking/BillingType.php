<?php

namespace App\Form\Booking;

use App\Entity\Booking\Billing;
use App\Service\Booking\BillingItemDerivedAmountsCalculator;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BillingType extends AbstractType
{
    /**
     * @var BillingItemDerivedAmountsCalculator
     */
    private $derivedAmountsCalculator;

    public function __construct(BillingItemDerivedAmountsCalculator $derivedAmountsCalculator)
    {
        $this->derivedAmountsCalculator = $derivedAmountsCalculator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $readonlyAmountAttr = [
            'class' => 'form-control',
            'readonly' => 'readonly',
        ];

        $builder
            ->add('paymentModeCardPercent', NumberType::class, [
                'label' => 'POS (%)',
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'empty_data' => '0',
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-payment-mode-pct-pos',
                    'min' => 0,
                    'step' => '0.01',
                ],
            ])
            ->add('paymentModeMobipaidPercent', NumberType::class, [
                'label' => 'Online (%)',
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'empty_data' => '0',
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-payment-mode-pct-online',
                    'min' => 0,
                    'step' => '0.01',
                ],
            ])
            ->add('paymentModeFxEuro', NumberType::class, [
                'label' => 'Euros',
                'required' => false,
                'scale' => 4,
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-payment-mode-fx-eur',
                    'min' => 0,
                    'step' => '0.0001',
                ],
                'help' => 'FX Rate.',
            ])
            ->add('paymentModePayNowPercent', NumberType::class, [
                'label' => '% Pay Now',
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'empty_data' => '0',
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-payment-mode-pay-now-pct',
                    'min' => 0,
                    'max' => 100,
                ],
            ])
            ->add('items', CollectionType::class, [
                'entry_type' => BillingItemType::class,
                'entry_options' => ['label' => false],
                'allow_add' => false,
                'allow_delete' => false,
                'by_reference' => false,
            ])
            ->add('extrasSubTotalCashMurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'extras-mur'],
            ])
            ->add('extrasSubTotalCashEurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'extras-eur'],
            ])
            ->add('extrasSubTotalPosDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'extras-pos'],
            ])
            ->add('extrasSubTotalOnlineDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'extras-online'],
            ])
            ->add('grandTotalCashMurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'grand-mur'],
            ])
            ->add('grandTotalCashEurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'grand-eur'],
            ])
            ->add('grandTotalPosDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'grand-pos'],
            ])
            ->add('grandTotalOnlineDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'grand-online'],
            ])
            ->add('payNowCashMurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paynow-mur'],
            ])
            ->add('payNowCashEurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paynow-eur'],
            ])
            ->add('payNowPosDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paynow-pos'],
            ])
            ->add('payNowOnlineDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paynow-online'],
            ])
            ->add('payAtDeskCashMurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paydesk-mur'],
            ])
            ->add('payAtDeskCashEurDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paydesk-eur'],
            ])
            ->add('payAtDeskPosDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paydesk-pos'],
            ])
            ->add('payAtDeskOnlineDisplay', NumberType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'attr' => $readonlyAmountAttr + ['data-billing-total' => 'paydesk-online'],
            ])
            ->add('rcfaFee', NumberType::class, [
                'label' => 'RCFA Fee (%)',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-rcfa-pct',
                    'min' => 0,
                    'max' => 100,
                    'step' => '0.01',
                ],
            ])
            ->add('rcfaFeeAmountDisplay', NumberType::class, [
                'label' => 'RCFA Fee (MUR)',
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-rcfa-amount',
                    'readonly' => 'readonly',
                ],
            ])
            ->add('digiPlatformPercent', NumberType::class, [
                'label' => 'Digi platform (%)',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'empty_data' => '0',
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-digi-pct',
                    'min' => 0,
                    'max' => 100,
                    'step' => '0.01',
                ],
            ])
            ->add('digiPlatformAmountDisplay', NumberType::class, [
                'label' => 'Digi platform (MUR)',
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-digi-amount',
                    'readonly' => 'readonly',
                ],
            ])
            ->add('brandFeePercent', NumberType::class, [
                'label' => 'Brand fee (%)',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'empty_data' => '0',
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-brand-pct',
                    'min' => 0,
                    'max' => 100,
                    'step' => '0.01',
                ],
            ])
            ->add('brandFeeAmountDisplay', NumberType::class, [
                'label' => 'Brand fee (MUR)',
                'mapped' => false,
                'required' => false,
                'html5' => true,
                'scale' => 2,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-disbursement-brand-amount',
                    'readonly' => 'readonly',
                ],
            ])
            ->add('paymentAtDesk', NumberType::class, [
                'label' => 'Cash',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control billing-payment-at-desk-mur',
                    'readonly' => 'readonly',
                    'min' => 0,
                ],
            ])
            ->add('insuranceDeposit', NumberType::class, [
                'label' => 'Insurance Deposit Pre Authorised',
                'html5' => true,
                'required' => true,
                'scale' => 2,
                'label_attr' => [
                    'class' => 'col-sm-4 control-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                    'min' => 0,
                ],
            ]);

        $builder->addEventListener(FormEvents::POST_SET_DATA, function (FormEvent $event) {
            $billing = $event->getData();
            if (!$billing instanceof Billing) {
                return;
            }
            $form = $event->getForm();
            $this->derivedAmountsCalculator->recalculateAll($billing);
            $this->populateDisplayTotals($form, $billing);
        });

        $builder->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
            $billing = $event->getData();
            if (!$billing instanceof Billing) {
                return;
            }
            $this->derivedAmountsCalculator->recalculateAll($billing);
            $this->derivedAmountsCalculator->applyPayNowSplitToDeskFields($billing);
        });
    }

    private function populateDisplayTotals(FormInterface $form, Billing $billing): void
    {
        $form->get('extrasSubTotalCashMurDisplay')->setData($billing->sumExtrasAmountCashMur());
        $form->get('extrasSubTotalCashEurDisplay')->setData($billing->sumExtrasAmountCashEur());
        $form->get('extrasSubTotalPosDisplay')->setData($billing->sumExtrasAmountPos());
        $form->get('extrasSubTotalOnlineDisplay')->setData($billing->sumExtrasAmountOnline());
        $form->get('grandTotalCashMurDisplay')->setData($billing->sumAmountCashMur());
        $form->get('grandTotalCashEurDisplay')->setData($billing->sumAmountCashEur());
        $form->get('grandTotalPosDisplay')->setData($billing->sumAmountPos());
        $form->get('grandTotalOnlineDisplay')->setData($billing->sumAmountOnline());
        $form->get('payNowCashMurDisplay')->setData($billing->getPayNowShareForChannel('mur'));
        $form->get('payNowCashEurDisplay')->setData($billing->getPayNowShareForChannel('eur'));
        $form->get('payNowPosDisplay')->setData($billing->getPayNowShareForChannel('pos'));
        $form->get('payNowOnlineDisplay')->setData($billing->getPayNowShareForChannel('online'));
        $form->get('payAtDeskCashMurDisplay')->setData($billing->getPayAtDeskShareForChannel('mur'));
        $form->get('payAtDeskCashEurDisplay')->setData($billing->getPayAtDeskShareForChannel('eur'));
        $form->get('payAtDeskPosDisplay')->setData($billing->getPayAtDeskShareForChannel('pos'));
        $form->get('payAtDeskOnlineDisplay')->setData($billing->getPayAtDeskShareForChannel('online'));
        $form->get('rcfaFeeAmountDisplay')->setData($billing->getDisbursementRcfaAmountCashMur());
        $form->get('digiPlatformAmountDisplay')->setData($billing->getDisbursementDigiAmountCashMur());
        $form->get('brandFeeAmountDisplay')->setData($billing->getDisbursementBrandAmountCashMur());
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Billing::class,
        ]);
    }
}
