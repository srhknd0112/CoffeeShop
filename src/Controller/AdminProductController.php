<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminProductController extends AbstractController
{
    // Afficher tous les produits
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

    // Ajouter un produit
    #[Route('/admin/product/ajouter', name: 'app_admin_product_ajouter')]
    public function ajouter(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Créer un nouveau produit
        $product = new Product();

        // Créer le formulaire
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        // Vérifier si le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Le produit a bien été ajouté.');

            return $this->redirectToRoute('app_admin_product');
        }

        return $this->render('admin_product/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Ajouter un produit',
        ]);
    }

    // Modifier un produit
    #[Route('/admin/product/modifier/{id}', name: 'app_admin_product_modifier')]
    public function modifier(
        Product $product,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Créer le formulaire avec le produit existant
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        // Vérifier si le formulaire est envoyé et valide
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le produit a bien été modifié.');

            return $this->redirectToRoute('app_admin_product');
        }

        return $this->render('admin_product/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Modifier un produit',
        ]);
    }

    // Supprimer un produit
    #[Route('/admin/product/supprimer/{id}', name: 'app_admin_product_supprimer', methods: ['POST'])]
    public function supprimer(
        Product $product,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier le jeton CSRF
        if ($this->isCsrfTokenValid(
            'supprimer' . $product->getId(),
            $request->request->get('_token')
        )) {
            $entityManager->remove($product);
            $entityManager->flush();

            $this->addFlash('success', 'Le produit a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_product');
    }
}
