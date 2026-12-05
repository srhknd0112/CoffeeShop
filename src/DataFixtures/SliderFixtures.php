<?php

namespace App\DataFixtures;

use App\Entity\Slider;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SliderFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $sliders = [
            [
                'title' => 'Bienvenue chez Coffee Shop',
                'content' => 'Découvrez notre sélection de cafés de qualité.',
                'buttonText' => 'Découvrir nos cafés',
                'buttonLink' => '/produit'
            ],
            [
                'title' => 'Un café pour chaque moment',
                'content' => 'Profitez de cafés aux saveurs uniques.',
                'buttonText' => 'Voir nos produits',
                'buttonLink' => '/produit'
            ],
            [
                'title' => 'Nos cafés vous attendent',
                'content' => 'Découvrez nos meilleures ventes et nos nouveautés.',
                'buttonText' => 'Découvrir',
                'buttonLink' => '/produit'
            ],
        ];

        foreach ($sliders as $donnees) {

            $slider = new Slider();

            $slider->setTitle($donnees['title']);
            $slider->setContent($donnees['content']);
            $slider->setButtonText($donnees['buttonText']);
            $slider->setButtonLink($donnees['buttonLink']);

            $manager->persist($slider);
        }

        $manager->flush();
    }
}
