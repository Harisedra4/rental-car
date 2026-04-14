<?php

namespace App\Form\expenses;

use App\Entity\ExpensesIncurred;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpensesFormType extends AbstractType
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
             ->add('transactionDate',  DateType::class, [
                'label' => false,
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'data' => new \DateTime(),
                'attr' => [
                    'class' => 'form-control',
                ]
            ])
            ->add('amount',  NumberType::class, [
                'label' => false,
                'required' => true,
                'html5' => true,
                'scale' => 2,
                'attr' => [
                    'class' => 'form-control',
                    'step' => '1'
                ]
            ])
             ->add('description', TextareaType::class, [
                'label' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'description'
                ]
            ]);


    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExpensesIncurred::class,
            'booking_choices' => []
        ]);
    }
}
