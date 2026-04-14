<?php

namespace App\Form\Template\Notification;

use App\Entity\Template\Notification\Whatsapp;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WhatsappFormType extends AbstractType
{
    /**
     * @var WhatsappTemplateService
     */
    private $variableService;

    public function __construct(WhatsappTemplateService $variableService)
    {
        $this->variableService = $variableService;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $availableVariables = $this->variableService->getFlattenedVariables();
        // Inverser le tableau pour avoir la variable comme valeur et le label comme clé
        $choices = array_flip($availableVariables);

        $builder
            ->add('title', TextType::class, [
                'required' => true
            ])
            ->add('content', TextareaType::class, [
                'required' => true,
                'attr' => [
                    'rows' => 10
                ]
            ])
            ->add('variable_selector', ChoiceType::class, [
                'mapped' => false,
                'required' => false,
                'choices' => $choices,
                'placeholder' => 'Select a variable to insert',
                'attr' => [
                    'class' => 'form-control variable-selector select2'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Whatsapp::class,
        ]);
    }
}
