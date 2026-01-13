<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class User1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('userName', null, ['label' => 'Votre numero', 'attr' => ['class' => 'form-control']])
            ->add('nom', null, ['label' => 'Votre nom', 'attr' => ['class' => 'form-control']])
            ->add('prenom', null, ['label' => 'Votre prenom', 'attr' => ['class' => 'form-control']])
            ->add('adresse', null, ['label' => 'Votre adresse', 'attr' => ['class' => 'form-control']])
            ->add('email', null, ['label' => 'Votre email', 'attr' => ['class' => 'form-control', 'placeholder' => "(facultatif)"]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
