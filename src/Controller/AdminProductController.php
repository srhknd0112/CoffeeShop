<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminProductController extends AbstractController
{
    #[Route('/admin/product', name: 'app_admin_product')]
    public function index(ProductRepository $productRepository): Response
    {
        // Récupérer tous les produits
        $products = $productRepository->findAll();

        // Envoyer les produits à la vue
        return $this->render('admin_product/index.html.twig', [
            'products' => $products,
        ]);
    }
}
