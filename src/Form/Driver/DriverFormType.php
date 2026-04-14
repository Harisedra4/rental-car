<?php

namespace App\Form\Driver;

use App\Entity\Driver\Driver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DriverFormType extends AbstractType
{
    const MONTHS = [
        'January'   => 1,
        'February'  => 2,
        'March'     => 3,
        'April'     => 4,
        'May'       => 5,
        'June'      => 6,
        'July'      => 7,
        'August'    => 8,
        'September' => 9,
        'October'   => 10,
        'November'  => 11,
        'December'  => 12
    ];

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'First Name',
                'required' => true
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last Name',
                'required' => true
            ])
            ->add('localAddress', TextType::class, [
                'label' => 'Local Address',
                'required' => false
            ])
            ->add('address', TextType::class, [
                'label' => 'Permanent Address',
                'required' => true
            ])
            ->add('city', TextType::class, [
                'label' => 'City',
                'required' => true
            ])
            ->add('country', TextType::class, [
                'label' => 'Country',
                'required' => true
            ])
            ->add('phone', TextType::class, [
                'label' => 'Phone Number',
                'required' => true
            ])
            ->add('nicNumber', TextType::class, [
                'label' => 'NIC Number',
                'required' => false
            ])
            ->add('passportNumber', TextType::class, [
                'label' => 'Passport Number',
                'required' => false
            ])
            ->add('passportExpiryMonth', ChoiceType::class, [
                'label' => 'Passport Expiry Month',
                'choices' => self::MONTHS,
                'expanded' => false,
                'multiple' => false,
                'required' => false,
                'placeholder' => 'Select Month'
            ])
            ->add('passportExpiryYear', IntegerType::class, [
                'label' => 'Passport Expiry Year',
                'required' => false
            ])
            ->add('drivingLicense', TextType::class, [
                'label' => 'Driving License',
                'required' => false
            ])
        ;

        // File uploads (not mapped to entity)
        $builder
            ->add('attachmentPassport', FileType::class, [
                'label' => 'Upload Passport',
                'mapped' => false,
                'required' => false,
                'multiple' => false
            ])
            ->add('attachmentLicense', FileType::class, [
                'label' => 'Upload Driving License',
                'mapped' => false,
                'required' => false,
                'multiple' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Driver::class,
        ]);
    }
}
