<?php

namespace App\Form\Booking;

use App\Entity\Booking\BillingItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BillingItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('itemType', HiddenType::class, [
                'required' => true,
            ])
            ->add('sortOrder', HiddenType::class, [
                'required' => true,
            ])
            ->add('days', IntegerType::class, [
                'label' => 'Days',
                'required' => false,
                'attr' => [
                    'class' => 'form-control billing-item-days',
                    'min' => 0,
                ],
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Qty',
                'required' => true,
                'attr' => [
                    'class' => 'form-control billing-item-quantity',
                    'min' => 0,
                ],
            ])
            ->add('unitPrice', NumberType::class, [
                'label' => 'Unit price',
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control billing-item-unit-price',
                    'min' => 0,
                ],
            ])
            ->add('amountCashMur', NumberType::class, [
                'label' => 'Cash MUR',
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control billing-item-amount billing-amount-cash-mur',
                    'min' => 0,
                    'readonly' => 'readonly',
                ],
            ])
            ->add('amountCashEur', NumberType::class, [
                'label' => 'Cash EUR',
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control billing-item-amount billing-amount-cash-eur',
                    'min' => 0,
                    'readonly' => 'readonly',
                ],
            ])
            ->add('amountPos', NumberType::class, [
                'label' => 'POS',
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control billing-item-amount billing-amount-pos',
                    'min' => 0,
                    'readonly' => 'readonly',
                ],
            ])
            ->add('amountOnline', NumberType::class, [
                'label' => 'Online',
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control billing-item-amount billing-amount-online',
                    'min' => 0,
                    'readonly' => 'readonly',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BillingItem::class,
            'label' => false,
        ]);
    }
}
