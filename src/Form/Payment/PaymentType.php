<?php

namespace App\Form\Payment;

use App\Entity\Payment\Payment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('toCarSupplier', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('toServiceProvider', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('rcfaFee', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('digiPlatformFee', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('brandFee', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('adminFee', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('atDesk', NumberType::class, [
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                ],
            ])
            ->add('paymentMethod', ChoiceType::class, [
                'required' => false,
                'placeholder' => '-- Select Payment Method --',
                'choices' => [
                    'Cash MUR' => 'mur',
                    'POS' => 'pos',
                    'Online' => 'online',
                    'Cash EUR' => 'eur',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('paymentAmount', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                    'class' => 'form-control',
                    'placeholder' => 'Enter amount',
                ],
            ])
            ->add('items', CollectionType::class, [
                'entry_type' => PaymentItemType::class,
                'entry_options' => ['label' => false]
            ])
        ;
        
        // Add InsuranceDeposit as embedded form
        $builder->add('insuranceDeposit', InsuranceDepositType::class, [
            'required' => false,
            'label' => false,
            'mapped' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Payment::class,
        ]);
    }
}
