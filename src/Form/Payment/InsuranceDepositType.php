<?php

namespace App\Form\Payment;

use App\Entity\Payment\InsuranceDeposit;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InsuranceDepositType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('isClaimed', CheckboxType::class, [
                'required' => false,
                'label' => 'Claim',
            ])
            ->add('claimedAmount', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'class' => 'form-control insurance-claimed-amount'
                ],
            ])
            ->add('paymentMethod', ChoiceType::class, [
                'choices' => [
                    'Cash EUR' => 'cash-eur',
                    'Cash MUR' => 'cash-mur',
                    'Online' => 'online',
                    'POS' => 'pos',
                ],
                'placeholder' => 'Select payment method',
                'required' => false,
                 'attr' =>[
                     'class' => 'form-control select2'
                 ]
            ])
            ->add('preAuthorisedAmmount', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'class' => 'form-control insurance-pre-authorized',
                    'data-method' => 'cash'
                ],
            ])
            ->add('releasedAmount', NumberType::class, [
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'class' => 'form-control insurance-released',
                    'readonly' => true,
                    'data-method' => 'cash'
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => InsuranceDeposit::class,
            'required' => false,
        ]);
    }
}
