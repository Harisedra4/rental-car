<?php

namespace App\Form\Partner;

use App\Entity\Partner\Partner;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PartnerFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('corporateName', TextType::class, [
                'required' => true,
                'label' => 'Corporate Name',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Corporate Name',
                    'class' => 'form-control'
                ]
            ])
            ->add('accountManager', TextType::class, [
                'required' => false,
                'label' => 'Account Manager',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Account Manager',
                    'class' => 'form-control'
                ]
            ])
            ->add('address', TextType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Address',
                    'class' => 'form-control'
                ]
            ])
            ->add('phone', TextType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Phone',
                    'class' => 'form-control'
                ]
            ])
            ->add('email', EmailType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'email@example.com',
                    'class' => 'form-control'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Partner::class,
        ]);
    }
}