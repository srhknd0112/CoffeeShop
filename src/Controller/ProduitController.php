<?php

namespace App\Controller;

// On importe le repository des produits
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitController extends AbstractController
{
    // Route pour afficher la liste des produits
    #[Route('/produit', name: 'app_produit', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        // On récupère tous les produits dans la base de données
        $produits = $productRepository->findAll();

        // On envoie les produits à la page Twig
        return $this->render('produit/index.html.twig', [
            'produits' => $produits,
        ]);
    }
}
