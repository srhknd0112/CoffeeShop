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

            // Vérifier si la marque existe déjà
            $brand = $manager->getRepository(Brand::class)
                ->findOneBy(['name' => $name]);

            if ($brand === null) {
                $brand = new Brand();
                $brand->setName($name);

                $manager->persist($brand);
            }

            // Garder la référence de la marque
            $this->addReference('brand-' . $index, $brand);
        }

        $manager->flush();
    }
}
