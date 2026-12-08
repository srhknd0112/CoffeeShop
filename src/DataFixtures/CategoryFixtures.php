<?php

namespace App\DataFixtures;


use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const array NAMES = [
        'Café en grains',
        'Café moulu',
        'Capsules'
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::NAMES as $index => $name) {

            // On vérifie si la catégorie existe déjà
            $category = $manager->getRepository(Category::class)
                ->findOneBy(['name' => $name]);

            // Si elle n'existe pas, on la crée
            if ($category === null) {
                $category = new Category();
                $category->setName($name);

                $manager->persist($category);
            }

            // On garde une référence pour ProductFixtures
            $this->addReference('category-' . $index, $category);
        }

        $manager->flush();
    }
}
