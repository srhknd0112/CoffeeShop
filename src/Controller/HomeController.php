<?php

namespace App\Controller;

use App\Repository\SliderRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/accueil', name: 'app_home', methods: ['GET'])]
    public function index(
        SliderRepository $sliderRepository,
        ProductRepository $productRepository
    ): Response {

        // On récupère les produits qui sont des meilleures ventes
        $tendances = $productRepository->findBy([
            'best_seller' => true
        ]);

        // On récupère le premier slider de la base de données
        $slider = $sliderRepository->findOneBy([]);

        // On envoie les données à la page d'accueil
        return $this->render('home/index.html.twig', [
            'produits' => $tendances,
            'slider' => $slider,
        ]);
    }
}
