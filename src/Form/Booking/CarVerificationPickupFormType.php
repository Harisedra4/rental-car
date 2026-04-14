<?php

namespace App\Form\Booking;


use App\DTO\CarVerification\CarVerification;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CarVerificationPickupFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('odometer', IntegerType::class, [
              'required' => true
            ])
            ->add('comment', TextareaType::class, [
                'required' => false
            ])
            ->add('spareWheel', CheckboxType::class, [
                'required' => false
            ])
            ->add('liftingJack', CheckboxType::class, [
                'required' => false
            ])
            ->add('toolKit', CheckboxType::class, [
                'required' => false
            ])
            ->add('aerial', CheckboxType::class, [
                'required' => false
            ])
            ->add('fireExtinguisher', CheckboxType::class, [
                'required' => false
            ])
            ->add('cigaretteLighter', CheckboxType::class, [
                'required' => false
            ])
            ->add('wheelDisk', CheckboxType::class, [
            'required' => false
            ])
            ->add('triangle', CheckboxType::class, [
            'required' => false
            ])
            ->add('fuel', CheckboxType::class, [
            'required' => false
            ])
            ->add('roofRack', CheckboxType::class, [
                'required' => false
            ])
            ->add('babySeat', CheckboxType::class, [
                'required' => false
            ])
            ->add('prams', CheckboxType::class, [
                'required' => false
            ])
            ->add('gps', CheckboxType::class, [
                'required' => false
            ])
            ->add('wifi', CheckboxType::class, [
                'required' => false
            ])
            ->add('oneWayReturn', CheckboxType::class, [
                'required' => false
            ])
            ->add('oddHours', CheckboxType::class, [
                'required' => false
            ])
            ->add('additionalDriver', CheckboxType::class, [
                'required' => false
            ])
            ->add('returnToDifferentLocation', CheckboxType::class, [
                'required' => false
            ])
            ->add('uploadedFileNames', HiddenType::class, [
                'required' => false,
                'mapped' => false,
                'attr' => ['class' => 'uploaded-file-names-hidden'],
            ])

//            ->add('registrationNumber', TextType::class, [
//                'required' => true,
//
//            ])
//            ->add('car', ChoiceType::class, [
//                'choices'  => $this->getCarChoices($options['cars']),
//                'expanded' => false,
//                'multiple' => false,
//                'required' => true,
//                'mapped'   => false,
//                'data'     => $options['selectedCar']
//            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CarVerification::class,
            'cars' => [],
            'selectedCar' => '',
            'allow_extra_fields' => true,
        ]);
    }

    private function getCarChoices(array $carEntities): array
    {
        $cars = [];
        foreach ($carEntities as $carEntity) {
           $cars[sprintf('%s - %s', $carEntity->getMake(), $carEntity->getModel())] = $carEntity->getCarReference()->getCode() ;
        }

        return $cars;
    }
}
