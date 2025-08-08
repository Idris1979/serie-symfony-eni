<?php

namespace App\Form;

use App\Entity\Serie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\NumberType;


class SerieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Title'
                ])
            ->add('overview', null, [
                'required'=> false, 
                ])
            ->add('status', ChoiceType::class, [
                'choices'=> [
                    'Canceled'=> 'Canceled',
                    'ended'=> 'ended',
                    'returning'=>'returning'
                ],
                'multiple'=>false

            ])
            ->add('vote', NumberType::class, [
    'label' => 'Note',
    'scale' => 1, // Très important : indiquez le nombre de décimales
    'html5' => true,
    'attr' => [
        'step' => '0.1' // Permet les sauts de 0.1
    ]
])
->add('popularity', NumberType::class, [
            'label' => 'Popularité',
            'scale' => 2, // Le nombre de décimales doit correspondre à votre entité
            'html5' => true,
            'attr' => ['step' => '0.01']
        ])
            ->add('genres')
            ->add('firstAirDate', DateType::class, [
                'html5'=>true,
                'widget'=>'single_text',
                ])
            ->add('lateAirDate')
            ->add('backdrop')
            ->add('poster')
            ->add('tmdbId')

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Serie::class,
        ]);
    }
}
