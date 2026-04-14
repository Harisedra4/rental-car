<?php

namespace App\Form\User;

use App\Entity\User\User;
use App\Entity\User\UserCategory;
use App\Entity\Vehicle\BusinessLead;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserCreateFormType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('username', TextType::class, [
                'required' => true
            ])
            ->add('email', EmailType::class, [
                'required' => true
            ])
            ->add('phone', TextType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => '+230 5XXX XXXX',
                ]
            ])
            ->add('name', TextType::class, [
                'required' => true
            ])
            ->add('password', PasswordType::class, [
              'required' => true
            ])
            ->add('userCategory', EntityType::class, [
                'required' => false,
                'class' => UserCategory::class,
                'choice_label' => 'title',
                'choice_attr' => function(UserCategory $category) {
                    return ['data-roles' => json_encode($category->getRoles())];
                },
                'multiple' => true,
                'expanded' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'User Category',
                    'class' => 'form-control select2',
                ],
            ])
            ->add('isActive', CheckboxType::class, [
                'required' => false
            ])
            ->add('businessLeads', EntityType::class, [
                'required' => false,
                'class' => BusinessLead::class,
                'choice_label' => function(BusinessLead $businessLead) {
                    return $businessLead->getName();
                },
                'multiple' => true,
                'expanded' => false,
                'label' => 'RCFA',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control select2',
                    'data-placeholder' => 'Select Business Leads',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
