<?php

namespace App\Form\Booking;


use App\DTO\Booking\BookingUpdateDTO;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;


class BookingEditFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('pickupDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'with_seconds' => false,
                'mapped' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Pickup Date',
                    'class' => 'form-control',
                ]
            ])
            ->add('returnDate', DateTimeType::class, [
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'with_seconds' => false,
                'mapped' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Return Date',
                    'class' => 'form-control',
                ]
            ])
            ->add('car', ChoiceType::class, [
                'choices' => $this->getCarChoices($options['cars']),
                'expanded' => false,
                'multiple' => false,
                'required' => true,
                'mapped' => false,
                'data' => $options['selectedCar']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BookingUpdateDTO::class,
            'cars' => [],
            'selectedCar' => ''
        ]);
    }

    private function getCarChoices(array $carEntities): array
    {
        $cars = [];
        foreach ($carEntities as $carEntity) {
            $cars[sprintf('%s - %s', $carEntity->getMake(), $carEntity->getModel())] = $carEntity->getCarReference()->getCode();
        }

        return $cars;
    }
}
