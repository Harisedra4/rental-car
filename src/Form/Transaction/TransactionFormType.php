<?php

namespace App\Form\Transaction;


use App\Entity\Transaction\Transaction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TransactionFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('invoiceNumber', NumberType::class, [
                'label' => 'Invoice Number',
                'required' => false
            ])
            ->add('amount', NumberType::class, [
                'label' => 'Amount Before Discount',
                'required' => true
            ])
            ->add('discountAmount', NumberType::class, [
                'label' => 'Discounted Amount',
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])
            ->add('netPayableAmount', NumberType::class, [
                'label' => 'Net Payable Amount',
                'required' => true,
                'attr' => [
                    'readonly' => true,
                ],
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Transaction::class,
        ]);
    }
}
