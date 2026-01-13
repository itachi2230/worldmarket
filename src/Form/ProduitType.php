<?php

namespace App\Form;

use App\Entity\Produit;
use App\Entity\Categorie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('categorie', EntityType::class, ['class' => Categorie::class, 'choice_label' => 'nom', 'attr' => ['class' => 'form-control']])
            ->add('description', TextareaType::class, ['attr' => ['class' => 'form-control']])
            ->add('prix', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('prixARreduction', TextType::class, ['label' => "Pourcentage de reduction", 'required' => false, 'attr' => ['placeholder' => "Laissez vide sauf s'il y'a reduction. ", 'class' => 'form-control']])
            ->add('dispo', TextType::class, ['required' => false, 'attr' => ['class' => 'form-control', 'placeholder' => "1 pour 'disponible' et 0 pour 'pas disponible'"]])
            ->add('images', FileType::class, ['multiple' => true, 'mapped' => false, 'required' => false, 'attr' => ['class' => 'form-control',]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }
}
