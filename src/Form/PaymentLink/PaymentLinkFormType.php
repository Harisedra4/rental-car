<?php

namespace App\Form\PaymentLink;

use App\Entity\PaymentLink;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentLinkFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $choices = $options['booking_choices'] ?? [];
        $builder
            ->add('bookingRef', ChoiceType::class, [
                'label' => 'Booking Reference',
                'placeholder' => 'Select a booking...',
                'choices' => $choices,
                'attr' => [
                    'class' => 'form-control select2',
                    'data-placeholder' => 'Search by booking reference or customer name...'
                ]
            ])
            ->add('rentalPaymentLink', UrlType::class, [
                'label' => 'Rental Payment URL',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://payment-provider.com/rental/...']
            ])
            ->add('servicePaymentLink', UrlType::class, [
                'label' => 'Service Payment URL',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://payment-provider.com/service/...']
            ])
            ->add('insurancePaymentLink', UrlType::class, [
                'label' => 'Insurance Payment URL',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://payment-provider.com/insurance/...']
            ])
             ->add('mobipaidPaymentLink', UrlType::class, [
                'label' => 'Mobipaid Payment URL',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://payment-provider.com/mobipaid/...']
            ])
             ->add('mobipaidInsurancePreAthLink', UrlType::class, [
                'label' => 'Mobipaid preauthorization URL',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://payment-provider.com/preauthorization/...']
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Active',
                'required' => false,
                'attr' => ['class' => 'form-check-input']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PaymentLink::class,
            'booking_choices' => []
        ]);
    }
}
