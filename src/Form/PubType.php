<?php

namespace App\Form;

use App\Entity\Pub;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PubType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lien', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('info', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('image', FileType::class, ['multiple' => false, 'mapped' => false, 'required' => false, 'attr' => ['class' => 'form-control']])
            ->add('actif', CheckboxType::class, ['mapped' => false, 'required' => false, 'attr' => ['class' => '']])
            ->add('type', null, ['label' => 'Type:(0 pour slider; 1 pour small1; 2 pour small2)', 'required' => false, 'attr' => ['class' => '', 'value' => '0']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pub::class,
        ]);
    }
}
