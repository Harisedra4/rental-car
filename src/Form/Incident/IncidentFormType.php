<?php

namespace App\Form\Incident;


use App\Entity\Incident;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IncidentFormType extends AbstractType
{
        public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $choices = $options['booking_choices'] ?? [];
        $builder
            ->add('bookingRef', ChoiceType::class, [
                'label' => false,
                'placeholder' => 'Select a booking...',
                'choices' => $choices,
                'attr' => [
                    'class' => 'form-control select2',
                    'data-placeholder' => 'Search by booking reference '
                ]
            ])
            ->add('reason', ChoiceType::class, [
                'label' => false,
                'placeholder' => 'Select a reporting...',
                'choices' => [
                    'Accident' => 'Accident',
                    'Vehicle damage' => 'vehicle damage',
                    'Customer complaint' => 'customer complaint',
                    'Service improvement suggestion' => 'Service improvement suggestion',
                    'Payment issue' => 'payment issue',
                    'Other' => 'other',
                ],
                'attr' => [
                    'class' => 'form-control select2',
                    'data-placeholder' => 'Select a reporting...'
                ]
            ])
            ->add('content', TextareaType::class, [
                'label' => false,
                'attr' => [
                    'class' => 'form-control'
                ]
            ]);



    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Incident::class,
            'booking_choices' => [],

        ]);
    }
}
