<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminCategoryController extends AbstractController
{
    // Afficher toutes les catégories
    #[Route('/admin/category', name: 'app_admin_category')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();

        return $this->render('admin_category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    // Ajouter une catégorie
    #[Route('/admin/category/ajouter', name: 'app_admin_category_ajouter')]
    public function ajouter(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $category = new Category();

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($category);
            $entityManager->flush();

            $this->addFlash('success', 'La catégorie a bien été ajoutée.');

            return $this->redirectToRoute('app_admin_category');
        }

        return $this->render('admin_category/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Ajouter une catégorie',
        ]);
    }

    // Modifier une catégorie
    #[Route('/admin/category/modifier/{id}', name: 'app_admin_category_modifier')]
    public function modifier(
        Category $category,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'La catégorie a bien été modifiée.');

            return $this->redirectToRoute('app_admin_category');
        }

        return $this->render('admin_category/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Modifier une catégorie',
        ]);
    }

    // Supprimer une catégorie
    #[Route('/admin/category/supprimer/{id}', name: 'app_admin_category_supprimer', methods: ['POST'])]
    public function supprimer(
        Category $category,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier le jeton CSRF
        if ($this->isCsrfTokenValid(
            'supprimer' . $category->getId(),
            $request->request->get('_token')
        )) {
            // Vérifier si des produits utilisent cette catégorie
            if ($category->getProducts()->count() > 0) {
                $this->addFlash(
                    'error',
                    'Impossible de supprimer cette catégorie : des produits y sont associés.'
                );
            } else {
                $entityManager->remove($category);
                $entityManager->flush();

                $this->addFlash('success', 'La catégorie a bien été supprimée.');
            }
        }

        return $this->redirectToRoute('app_admin_category');
    }
}
