<?php

namespace App\Form\Vendor;

use App\Entity\Vendor\Vendor;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VendorFormType extends AbstractType
{
    const ACTIVITIES = [
        "Watersport" => "Watersport",
        "Under Seawalk" => "Under Seawalk",
        "Land Activities" => "Land Activities",
        "Sea Activities" => "Sea Activities",
        "Adventure" => "Adventure",
        "Diving Centre" => "Diving Centre",
        "Big Game Fishing" => "Big Game Fishing",
        "Shopping" => "Shopping",
        "Restaurant" => "Restaurant"
    ];

    const REGIONS = [
        "Trou D'eau Douce" => "Trou D'eau Douce",
        "Grand Bay" => "Grand Bay",
        "Chamouny" => "Chamouny",
        "Tamarin" => "Tamarin",
        "Pamplemousses" => "Pamplemousses",
        "Cascavelle" => "Cascavelle",
        "Mon Loisir" => "Mon Loisir",
        "La Preneuse" => "La Preneuse",
        "Riviere Noire" => "Riviere Noire",
        "Floreal" => "Floreal",
        "Vieux Grand Port" => "Vieux Grand Port",
    ];

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
            ])
            ->add('description', TextType::class, [
                'required' => false,
            ])
            ->add('activity', ChoiceType::class, [
                'choices'  => $options['categories'],
                'expanded' => false,
                'multiple' => false,
                'required' => true,
                'data'     => $options['activity']
            ])
            ->add('region', ChoiceType::class, [
                'choices'  => self::REGIONS,
                'expanded' => false,
                'multiple' => false,
                'required' => true,
                'data'     => $options['region']
            ])
            ->add('discountPercentage', NumberType::class, [
                'required' => true,
            ])
            ->add('latitude', TextType::class, [
                'required' => true,
            ])
            ->add('longitude', TextType::class, [
                'required' => true,
            ])
            ->add('placeId', TextType::class, [
                'required' => false,
            ])
            ->add('phone', TextType::class, [
                'required' => false,
            ])
            ->add('address', TextType::class, [
                'required' => false,
            ])
            ->add('website', TextType::class, [
                'required' => false,
            ])
            ->add('bookingUrl', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursMonday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursTuesday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursWednesday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursThursday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursFriday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursSaturday', TextType::class, [
                'required' => false,
            ])
            ->add('openingHoursSunday', TextType::class, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Vendor::class,
            'categories' => [],
            'activity' => '',
            'region' => ''
        ]);
    }
}
