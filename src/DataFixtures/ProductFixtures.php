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

            // Produits supplémentaires pour tester la pagination
            [
                'name' => 'Arabica Doux',
                'description' => 'Un café doux aux arômes délicats.',
                'price' => 7.90,
                'note' => 16,
                'family' => 'Florale',
                'country' => 'Brésil',
                'bestSeller' => false,
                'brand' => 0,
                'category' => 0
            ],
            [
                'name' => 'Espresso Forte',
                'description' => 'Un espresso corsé et intense.',
                'price' => 12.90,
                'note' => 19,
                'family' => 'Épicée',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 1,
                'category' => 1
            ],
            [
                'name' => 'Café Noisette',
                'description' => 'Un café aux notes gourmandes.',
                'price' => 8.50,
                'note' => 17,
                'family' => 'Gourmande',
                'country' => 'Colombie',
                'bestSeller' => false,
                'brand' => 2,
                'category' => 2
            ],
            [
                'name' => 'Arabica Premium',
                'description' => 'Un arabica de grande qualité.',
                'price' => 13.50,
                'note' => 19,
                'family' => 'Fruits rouges',
                'country' => 'Éthiopie',
                'bestSeller' => true,
                'brand' => 0,
                'category' => 2
            ],
            [
                'name' => 'Café Corsé',
                'description' => 'Un café puissant pour les amateurs.',
                'price' => 9.90,
                'note' => 18,
                'family' => 'Boisée',
                'country' => 'Vietnam',
                'bestSeller' => false,
                'brand' => 1,
                'category' => 0
            ],
            [
                'name' => 'Moka Doux',
                'description' => 'Un café rond avec des notes chocolatées.',
                'price' => 10.50,
                'note' => 17,
                'family' => 'Gourmande',
                'country' => 'Éthiopie',
                'bestSeller' => false,
                'brand' => 2,
                'category' => 1
            ],
            [
                'name' => 'Espresso Intense',
                'description' => 'Un espresso riche en arômes.',
                'price' => 11.90,
                'note' => 18,
                'family' => 'Épicée',
                'country' => 'Italie',
                'bestSeller' => true,
                'brand' => 0,
                'category' => 1
            ],
            [
                'name' => 'Café Matinal',
                'description' => 'Un café équilibré pour commencer la journée.',
                'price' => 6.50,
                'note' => 16,
                'family' => 'Fruits jaunes',
                'country' => 'Brésil',
                'bestSeller' => false,
                'brand' => 1,
                'category' => 2
            ],
            [
                'name' => 'Café Gourmet',
                'description' => 'Un café aux arômes subtils.',
                'price' => 14.90,
                'note' => 20,
                'family' => 'Florale',
                'country' => 'Colombie',
                'bestSeller' => true,
                'brand' => 2,
                'category' => 0
            ],
            [
                'name' => 'Ristretto',
                'description' => 'Un café court et concentré.',
                'price' => 8.90,
                'note' => 18,
                'family' => 'Boisée',
                'country' => 'Italie',
                'bestSeller' => false,
                'brand' => 0,
                'category' => 2
            ],
            [
                'name' => 'Café Délicat',
                'description' => 'Un café léger aux notes fruitées.',
                'price' => 7.50,
                'note' => 17,
                'family' => 'Fruits rouges',
                'country' => 'France',
                'bestSeller' => false,
                'brand' => 1,
                'category' => 1
            ],
        ];

        foreach ($produits as $donnees) {

            // Vérifier si le produit existe déjà
            $existant = $manager->getRepository(Product::class)
                ->findOneBy(['name' => $donnees['name']]);

            if ($existant !== null) {
                continue;
            }

            $product = new Product();

            $product->setName($donnees['name']);
            $product->setDescription($donnees['description']);
            $product->setPrice($donnees['price']);
            $product->setNote($donnees['note']);
            $product->setFamily($donnees['family']);
            $product->setCountry($donnees['country']);
            $product->setBestSeller($donnees['bestSeller']);

            $product->setBrand(
                $this->getReference(
                    'brand-' . $donnees['brand'],
                    Brand::class
                )
            );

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
