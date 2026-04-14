<?php

namespace App\Form\Payment;

use App\Entity\Payment\PaymentItem;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('title', TextType::class, [
                'disabled' => true,
                'required' => true
            ])
            ->add('rate', IntegerType::class, [
                'required' => true
            ])
            ->add('quantity', IntegerType::class, [
                'required' => true
            ])
            ->add('totalAmount', IntegerType::class, [
                'required' => true,
                'disabled' => true
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => PaymentItem::class,
        ]);
    }
}
