<?php

namespace App\Form\Renter;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class OnlineCheckinFormType extends AbstractType
{
    const months = [
        'January'   => 1,
        'February'  => 2,
        'March'     => 3,
        'April'      => 4,
        'May'        => 5,
        'June'       => 6,
        'July'       => 7,
        'August'     => 8,
        'September'  => 9,
        'October'    => 10,
        'November'   => 11,
        'December'   => 12
    ];

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        // Renter
        $builder
            ->add('renter_first_name', TextType::class)
            ->add('renter_last_name', TextType::class)
            ->add('renter_address', TextType::class)
            ->add('renter_city', TextType::class)
            ->add('renter_country', TextType::class)
            ->add('renter_phone', TextType::class)
            ->add('renter_email', TextType::class)
        ;

        // Driver 1
        $builder
            ->add('driver_1_first_name', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_last_name', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_local_address', TextType::class, [
                'required' => false
            ])
            ->add('driver_1_permanent_address', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_city', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_country', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_phone', TextType::class, [
                'required' => true
            ])
            ->add('driver_1_nic', TextType::class, [
                'required' => false
            ])
            ->add('driver_1_passport', TextType::class, [
                'required' => false
            ])
            ->add('driver_1_passport_expiry_year', IntegerType::class, [
                'required' => false
            ])
            ->add('driver_1_passport_expiry_month', ChoiceType::class, [
                'choices'  => self::months,
                'expanded' => false,
                'multiple' => false,
                'required' => false
            ])
            ->add('driver_1_driving_license', TextType::class, [
                'required' => false
            ])
        ;

        // Attachments
        $builder
            ->add('driver_1_attachments_passport', FileType::class, [
                'mapped'    => false,
                'required'  => false,
                'multiple'  => false
            ])
            ->add('driver_1_attachments_liscense', FileType::class, [
                'mapped'    => false,
                'required'  => false,
                'multiple'  => false
            ])
        ;


        if ($options['extraDriver']) {
            $builder
                ->add('driver_2_first_name', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_last_name', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_local_address', TextType::class, [
                    'required' => false
                ])
                ->add('driver_2_permanent_address', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_city', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_country', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_phone', TextType::class, [
                    'required' => true
                ])
                ->add('driver_2_nic', TextType::class, [
                    'required' => false
                ])
                ->add('driver_2_passport', TextType::class, [
                    'required' => false
                ])
                ->add('driver_2_passport_expiry_year', IntegerType::class, [
                    'required' => false
                ])
                ->add('driver_2_passport_expiry_month', ChoiceType::class, [
                    'choices'  => self::months,
                    'expanded' => false,
                    'multiple' => false,
                    'required' => false
                ])
                ->add('driver_2_driving_license', TextType::class, [
                    'required' => false
                ])
            ;

            // Attachments
            $builder
                ->add('driver_2_attachments_passport', FileType::class, [
                    'mapped'    => false,
                    'required'  => false,
                    'multiple'  => false
                ])
                ->add('driver_2_attachments_liscense', FileType::class, [
                    'mapped'    => false,
                    'required'  => false,
                    'multiple'  => false
                ])
            ;
        }
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
           'extraDriver' => false
        ]);

        $resolver->setAllowedTypes('extraDriver', 'bool');
    }
}
