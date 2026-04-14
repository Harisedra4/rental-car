<?php

namespace App\Form\Vehicle;

use App\Entity\Vehicle\BusinessLead;
use App\Entity\Vehicle\Supplier;
use App\Entity\Vehicle\Vehicle;
use App\Repository\Vehicle\BusinessLeadRepository;
use App\Repository\Vehicle\SupplierRepository;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VehicleFormType extends AbstractType
{

    /**
     * @var EntityManagerInterface
     */
    private $em;

    public function __construct(ManagerRegistry $registry)
    {
        $this->em = $registry->getManager('wp'); // Récupère l'Entity Manager "wp"
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $modelChoices = $this->em->getRepository(IdriveCarRentalItems::class)->findAll();
        
        // Récupérer le véhicule actuel pour vérifier s'il a déjà un business lead
        $vehicle = $builder->getData();
        $isEdit = $vehicle && $vehicle->getId();
// Change to allow replacement even if it was already assigned to business lead       $hasBusinessLead = $isEdit && $vehicle->getBusinessLead();
        $allowBusinessLeadChange = false;

        $builder
            ->add('model', ChoiceType::class, [
                'required' => true,
                'choices' => array_combine(
                    array_map(function (IdriveCarRentalItems $model) {
                        return $model->getManufacturer()->getManufacturerTitle() . ' - ' . $model->getModelName();
                    }, $modelChoices),
                    array_map(function (IdriveCarRentalItems $model) {
                        return $model->getItemId();
                    }, $modelChoices)
                ),
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Model',
                    'class' => 'form-control select2'
                ]
            ])
            ->add('supplier', EntityType::class, [
                'required' => true,
                'class' => Supplier::class,
                'choice_label' => 'name',
                'query_builder' => function (SupplierRepository $repository) {
                    return $repository->createQueryBuilder('s')
                        ->andWhere('s.status = :status')
                        ->setParameter('status', 'ACTIVE');
                },
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Supplier',
                    'class' => 'form-control select2'
                ]
            ])
            ->add('businessLead', EntityType::class, [
                'required' => false,
                'class' => BusinessLead::class,
                'choice_label' => 'name',
                'label' => 'RCFA',
                'query_builder' => function (BusinessLeadRepository $repository) {
                    return $repository->createQueryBuilder('bl')
                        ->orderBy('bl.name', 'ASC');
                },
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'RCFA',
                    'class' => 'form-control select2',
                    'disabled' => $allowBusinessLeadChange
                ],
                'help' => $allowBusinessLeadChange ? 'RCFA cannot be changed once assigned' : null,
                'help_attr' => [
                    'class' => $allowBusinessLeadChange ? 'text-warning' : null
                ]
            ])
            ->add('number', TextType::class, [
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Number',
                    'class' => 'form-control'
                ]
            ])
            ->add('information', TextareaType::class, [
                'required' => false,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Information',
                    'class' => 'form-control'
                ]
            ])
            ->add('status', ChoiceType::class, [
                'required' => true,
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Model',
                    'class' => 'form-control select2'
                ],
                'choices' => ['Active' => 'ACTIVE', 'Out of service' => Vehicle::STATUS_OUT_OF_SERVICE]
            ])
            ->add('insuranceRenewalDate', DateType::class, [
                'required' => false,
                'widget' => 'single_text', // important pour avoir un champ <input type="date">
                'html5' => true, // active le datepicker HTML5 si dispo
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Insurance Renewal Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('psvlRenewal', DateType::class, [
                'required' => false,
                'widget' => 'single_text', // important pour avoir un champ <input type="date">
                'html5' => true, // active le datepicker HTML5 si dispo
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'PSVL Renewal Date',
                    'class' => 'form-control'
                ]
            ])
            ->add('roadTaxRenewal', DateType::class, [
                'required' => false,
                'widget' => 'single_text', // important pour avoir un champ <input type="date">
                'html5' => true, // active le datepicker HTML5 si dispo
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Road Tax Renewal',
                    'class' => 'form-control'
                ]
            ])
            ->add('fitnessTestDate', DateType::class, [
                'required' => false,
                'widget' => 'single_text', // important pour avoir un champ <input type="date">
                'html5' => true, // active le datepicker HTML5 si dispo
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Fitness Test Date',
                    'class' => 'form-control'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Vehicle::class,
        ]);
    }
}
