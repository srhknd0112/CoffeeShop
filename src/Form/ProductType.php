<?php

namespace App\Form;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            // Nom du produit
            ->add('name', TextType::class, [
                'label' => 'Nom du produit',
                'required' => true,
            ])

            // Description du produit
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
            ])

            // Prix du produit
            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'required' => true,
                'scale' => 2,
            ])

            // Note du produit avec décimales
            ->add('note', NumberType::class, [
                'label' => 'Note',
                'required' => true,
                'scale' => 2,
            ])

            // Famille aromatique
            ->add('family', ChoiceType::class, [
                'label' => 'Famille aromatique',
                'required' => true,
                'placeholder' => 'Choisir une famille',
                'choices' => [
                    'Fruits jaunes' => 'Fruits jaunes',
                    'Épicée' => 'Épicée',
                    'Florale' => 'Florale',
                    'Boisée' => 'Boisée',
                    'Fruits rouges' => 'Fruits rouges',
                    'Gourmande' => 'Gourmande',
                ],
            ])

            // Pays d'origine
            ->add('country', ChoiceType::class, [
                'label' => 'Pays d’origine',
                'required' => true,
                'placeholder' => 'Choisir un pays',
                'choices' => [
                    'Italie' => 'Italie',
                    'France' => 'France',
                    'Brésil' => 'Brésil',
                    'Colombie' => 'Colombie',
                    'Éthiopie' => 'Éthiopie',
                    'Vietnam' => 'Vietnam',
                ],
            ])

            // Meilleure vente
            ->add('best_seller', CheckboxType::class, [
                'label' => 'Meilleure vente',
                'required' => false,
            ])

            // Sélection de la marque
            ->add('brand', EntityType::class, [
                'class' => Brand::class,
                'choice_label' => 'name',
                'label' => 'Marque',
                'placeholder' => 'Choisir une marque',
                'required' => true,
            ])

            // Sélection de la catégorie
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
