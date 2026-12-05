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

            $category = new Category();
            $category->setName($name);

            $manager->persist($category);

            $this->addReference('category-' . $index, $category);
        }

        $manager->flush();
    }
}
