<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BrandFixtures extends Fixture
{
    public const array NAMES = [
        'Lavazza',
        'Illy',
        'Carte Noire'
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::NAMES as $index => $name) {

            $brand = new Brand();
            $brand->setName($name);

            $manager->persist($brand);

            // On garde une référence
            $this->addReference('brand-' . $index, $brand);
        }

        $manager->flush();
    }
}
