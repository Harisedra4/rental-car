<?php

namespace App\Form\Vehicle;

use App\Entity\Vehicle\Supplier;
use App\Entity\Vehicle\Vehicle;
use App\Wp\Entity\IdriveCarRentalFeatures;
use App\Wp\Entity\IdriveCarRentalFuelTypes;
use App\Wp\Entity\IdriveCarRentalItems;
use App\Wp\Entity\IdriveCarRentalPriceGroups;
use App\Wp\Entity\IdriveCarRentalTransmissionTypes;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;

class SupplierFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Name',
                    'class' => 'form-control'
                ]
            ])
            ->add('type', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    'Company' => 'company',
                    'Private' => 'private'
                ],
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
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
            ->add('email', EmailType::class, [
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'email@wyz.com',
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
            ->add('bankDetail', TextType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Bank detail',
                    'class' => 'form-control'
                ]
            ])
            ->add('mainContact', TextType::class, [
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Main contact',
                    'class' => 'form-control'
                ]
            ])
            ->add('status', ChoiceType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'class' => 'form-control'
                ],
                'choices' => ['Active' => 'ACTIVE', 'Inactive' => 'INACTIVE']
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
            ->add('directorIdFile', VichFileType::class, [
                'required' => false,
                'label' => 'Director ID',
                'allow_delete' => true,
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
            'data_class' => Supplier::class,
        ]);
    }
}
