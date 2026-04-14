<?php

namespace App\Form\Booking;


use App\DTO\CarVerification\CarVerification;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class CarVerificationReturnFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('odometer', IntegerType::class, [
                'required' => true,
                'attr' => [
                    'min' => $options['previousOdometer'],
                ]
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
            ->add('file', FileType::class, [
                'required' => false,
                'mapped' => false,
                'multiple' => true,
                'label' => 'Photos',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control',
                    'accept' => 'image/*',
                    'capture' => 'environment',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CarVerification::class,
            'previousOdometer' => 0,
            'constraints' => [
                new Callback([$this, 'validate'])
            ],
        ]);

        $resolver->setAllowedTypes('previousOdometer', 'integer');
    }

    public function validate($data, ExecutionContextInterface $context): void
    {
        $previousOdometer = $context->getRoot()->getConfig()->getOption('previousOdometer');

        if ($data->getOdometer() < $previousOdometer) {
            $context->buildViolation('The odometer should not be less than pickup odometer')
                ->atPath('odometer')
                ->addViolation();
        }
    }

}
