<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\BrandRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitController extends AbstractController
{
    #[Route('/product', name: 'app_produit', methods: ['GET'])]
    public function index(
        Request $request,
        ProductRepository $productRepository,
        BrandRepository $brandRepository,
        CategoryRepository $categoryRepository
    ): Response {

        // Récupération des valeurs des filtres
        $marque = $request->query->get('marque');
        $categorie = $request->query->get('categorie');

        $prix = $request->query->get('prix_max');

        // Vérification du prix maximum
        $prixMax = null;

        if ($prix !== null && $prix !== '' && is_numeric($prix) && (float) $prix >= 0) {
            $prixMax = (float) $prix;
        }

        // Récupération des produits filtrés
        $produits = $productRepository->findWithFilters(
            $marque,
            $categorie,
            $prixMax
        );

        // Récupération des marques et catégories
        $marques = $brandRepository->findBy([], ['name' => 'ASC']);
        $categories = $categoryRepository->findBy([], ['name' => 'ASC']);

        return $this->render('produit/index.html.twig', [
            'produits' => $produits,
            'marques' => $marques,
            'categories' => $categories,
            'marqueSelectionnee' => $marque,
            'categorieSelectionnee' => $categorie,
            'prixMax' => $prix,
        ]);
    }
}
