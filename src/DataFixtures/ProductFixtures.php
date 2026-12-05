<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Brand;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $produits = [
            [
                'name' => 'Qualità Oro',
                'description' => 'Un café équilibré aux notes fruitées.',
                'price' => 8.90,
                'note' => 18,
                'family' => 'Fruits jaunes',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 0,
                'category' => 0
            ],
            [
                'name' => 'Espresso Barista',
                'description' => 'Un café intense avec une belle crema.',
                'price' => 9.50,
                'note' => 19,
                'family' => 'Épicée',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 0,
                'category' => 1
            ],
            [
                'name' => 'Classico',
                'description' => 'Un café doux et équilibré.',
                'price' => 10.90,
                'note' => 17,
                'family' => 'Florale',
                'country' => 'Italie',
                'bestSeller' => false,
                'brand' => 1,
                'category' => 0
            ],
            [
                'name' => 'Intenso',
                'description' => 'Un café puissant aux arômes persistants.',
                'price' => 11.50,
                'note' => 18,
                'family' => 'Boisée',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 1,
                'category' => 2
            ],
            [
                'name' => 'Lungo',
                'description' => 'Un café léger idéal pour une dégustation longue.',
                'price' => 6.90,
                'note' => 16,
                'family' => 'Fruits rouges',
                'country' => 'France',
                'bestSeller' => false,
                'brand' => 2,
                'category' => 2
            ],
            [
                'name' => 'Classique Moulu',
                'description' => 'Un café équilibré pour tous les jours.',
                'price' => 5.90,
                'note' => 17,
                'family' => 'Gourmande',
                'country' => 'France',
                'bestSeller' => false,
                'brand' => 2,
                'category' => 1
            ],
        ];

        foreach ($produits as $donnees) {

            $product = new Product();

            $product->setName($donnees['name']);
            $product->setDescription($donnees['description']);
            $product->setPrice($donnees['price']);
            $product->setNote($donnees['note']);
            $product->setFamily($donnees['family']);
            $product->setCountry($donnees['country']);
            $product->setBestSeller($donnees['bestSeller']);

            // On récupère la marque
            $product->setBrand(
                $this->getReference(
                    'brand-' . $donnees['brand'],
                    Brand::class
                )
            );

            // On récupère la catégorie
            $product->setCategory(
                $this->getReference(
                    'category-' . $donnees['category'],
                    Category::class
                )
            );

            $manager->persist($product);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            BrandFixtures::class,
            CategoryFixtures::class,
        ];
    }
}
