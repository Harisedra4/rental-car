<?php

namespace App\Form\Vehicle;

use App\Entity\Vehicle\Vehicle;
use Symfony\Component\Form\AbstractType;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class VehicleBlockingPeriodFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('vehicle', EntityType::class, [
                'label' => 'Vehicle',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control select2'
                ],
                'class' => Vehicle::class,
                'choice_label' => function (Vehicle $vehicle) {
                    return $vehicle->getLegacyModel() . ' - ' . $vehicle->getNumber();
                },
                'placeholder' => 'Select a vehicle',
                'required' => true,
                'multiple' => false,
                'expanded' => false,
            ])
            ->add('startDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'label' => 'Start date',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Start Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('endDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text', // important pour avoir un champ <input type="date">
                'html5' => true, // active le datepicker HTML5 si dispo
                'label' => 'End date',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'End Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'label' => 'Description',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Description',
                    'class' => 'form-control',
                    'rows' => 6
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => VehicleBlockingPeriod::class,
        ]);
    }
} 