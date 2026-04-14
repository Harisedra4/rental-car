<?php

namespace App\Form\Vehicle;

use App\Entity\Vehicle\BusinessLead;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;

class BusinessLeadFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
                'label' => 'Corporate',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Corporate',
                    'class' => 'form-control'
                ]
            ])
            ->add('companyRepresentative', TextType::class, [
                'required' => false,
                'label' => 'Company Representative',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Company Representative',
                    'class' => 'form-control'
                ]
            ])
            ->add('businessAddress', TextType::class, [
                'required' => false,
                'label' => 'Business Address',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Business Address',
                    'class' => 'form-control'
                ]
            ])
            ->add('phone', TextType::class, [
                'required' => false,
                'label' => 'Phone',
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
                'label' => 'Email',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Email',
                    'class' => 'form-control'
                ]
            ])
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false,
                'required' => !$options['is_edit'],
                'label' => 'Password',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => $options['is_edit'] ? 'Leave blank to keep current' : 'Password',
                    'class' => 'form-control'
                ],
                'help' => $options['is_edit'] ? 'Leave blank to keep current password' : null,
            ])
            ->add('brnFile', VichFileType::class, [
                'required' => false,
                'allow_delete' => true,
                'label' => 'BRN',
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control'
                ],
                'delete_label' => 'Remove file',
                'download_uri' => true,
                'download_label' => 'Download file',
                'asset_helper' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BusinessLead::class,
            'is_edit' => false,
        ]);
    }
}
