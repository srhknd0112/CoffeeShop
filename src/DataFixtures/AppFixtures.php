<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Slider;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création des marques si elles n'existent pas
        $marques = [];

        foreach (['Lavazza', 'Illy', 'Carte Noire'] as $nom) {
            $marque = $manager->getRepository(Brand::class)
                ->findOneBy(['name' => $nom]);

            if (!$marque) {
                $marque = new Brand();
                $marque->setName($nom);
                $manager->persist($marque);
            }

            $marques[$nom] = $marque;
        }

        // Création des catégories si elles n'existent pas
        $categories = [];

        foreach (['Café en grains', 'Café moulu', 'Capsules'] as $nom) {
            $categorie = $manager->getRepository(Category::class)
                ->findOneBy(['name' => $nom]);

            if (!$categorie) {
                $categorie = new Category();
                $categorie->setName($nom);
                $manager->persist($categorie);
            }

            $categories[$nom] = $categorie;
        }

        // Création des produits de test
        $produits = [
            [
                'name' => 'Qualità Oro',
                'description' => 'Un café équilibré aux notes fruitées.',
                'price' => 8.90,
                'note' => 4.5,
                'family' => 'Arabica',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 'Lavazza',
                'category' => 'Café en grains'
            ],
            [
                'name' => 'Espresso Barista',
                'description' => 'Un café intense avec une belle crema.',
                'price' => 9.50,
                'note' => 4.7,
                'family' => 'Robusta',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 'Lavazza',
                'category' => 'Café moulu'
            ],
            [
                'name' => 'Classico',
                'description' => 'Un café doux et équilibré.',
                'price' => 10.90,
                'note' => 4.4,
                'family' => 'Arabica',
                'country' => 'Italie',
                'bestSeller' => false,
                'brand' => 'Illy',
                'category' => 'Café en grains'
            ],
            [
                'name' => 'Intenso',
                'description' => 'Un café puissant aux arômes persistants.',
                'price' => 11.50,
                'note' => 4.6,
                'family' => 'Mélange',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 'Illy',
                'category' => 'Capsules'
            ],
            [
                'name' => 'Lungo',
                'description' => 'Un café léger idéal pour une dégustation longue.',
                'price' => 6.90,
                'note' => 4.2,
                'family' => 'Arabica',
                'country' => 'France',
                'bestSeller' => false,
                'brand' => 'Carte Noire',
                'category' => 'Capsules'
            ],
            [
                'name' => 'Classique Moulu',
                'description' => 'Un café équilibré pour tous les jours.',
                'price' => 5.90,
                'note' => 4.1,
                'family' => 'Mélange',
                'country' => 'France',
                'bestSeller' => false,
                'brand' => 'Carte Noire',
                'category' => 'Café moulu'
            ],
        ];

        foreach ($produits as $donnees) {

            // On vérifie si le produit existe déjà
            $produit = $manager->getRepository(Product::class)
                ->findOneBy(['name' => $donnees['name']]);

            if (!$produit) {
                $produit = new Product();

                $produit->setName($donnees['name']);
                $produit->setDescription($donnees['description']);
                $produit->setPrice($donnees['price']);
                $produit->setNote($donnees['note']);
                $produit->setFamily($donnees['family']);
                $produit->setCountry($donnees['country']);
                $produit->setBestSeller($donnees['bestSeller']);

                // On associe le produit à sa marque et sa catégorie
                $produit->setBrand($marques[$donnees['brand']]);
                $produit->setCategory($categories[$donnees['category']]);

                $manager->persist($produit);
            }
        }

        // Création du slider uniquement s'il n'existe pas déjà
        $slider = $manager->getRepository(Slider::class)->findOneBy([]);

        if (!$slider) {
            $slider = new Slider();
            $slider->setTitle('Bienvenue chez Coffee Shop');
            $slider->setContent('Découvrez notre sélection de cafés et profitez de nos produits.');
            $slider->setButtonText('Découvrir nos cafés');
            $slider->setButtonLink('/produit');

            $manager->persist($slider);
        }

        // Enregistrement de toutes les données en base
        $manager->flush();
    }
}
