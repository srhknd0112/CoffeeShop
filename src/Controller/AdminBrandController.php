<?php

namespace App\Controller;

use App\Entity\Brand;
use App\Form\BrandType;
use App\Repository\BrandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminBrandController extends AbstractController
{
    // Afficher la liste des marques
    #[Route('/admin/brand', name: 'app_admin_brand')]
    public function index(BrandRepository $brandRepository): Response
    {
        // Récupérer toutes les marques
        $brands = $brandRepository->findAll();

        // Envoyer les marques à la vue
        return $this->render('admin_brand/index.html.twig', [
            'brands' => $brands,
        ]);
    }

    // Ajouter une marque
    #[Route('/admin/brand/ajouter', name: 'app_admin_brand_ajouter')]
    public function ajouter(
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Création d'une nouvelle marque
        $brand = new Brand();

        // Création du formulaire
        $form = $this->createForm(BrandType::class, $brand);

        // Récupération des données envoyées
        $form->handleRequest($request);

        // Vérification du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement de la marque
            $manager->persist($brand);
            $manager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La marque a bien été ajoutée.');

            return $this->redirectToRoute('app_admin_brand');
        }

        // Affichage du formulaire
        return $this->render('admin_brand/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Ajouter une marque',
        ]);
    }

    // Modifier une marque
    #[Route('/admin/brand/modifier/{id}', name: 'app_admin_brand_modifier')]
    public function modifier(
        Brand $brand,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Création du formulaire avec la marque existante
        $form = $this->createForm(BrandType::class, $brand);

        // Récupération des données envoyées
        $form->handleRequest($request);

        // Vérification du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement des modifications
            $manager->flush();

            // Message de confirmation
            $this->addFlash('success', 'La marque a bien été modifiée.');

            return $this->redirectToRoute('app_admin_brand');
        }

        // Affichage du formulaire
        return $this->render('admin_brand/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Modifier une marque',
        ]);
    }

    // Supprimer une marque
    #[Route('/admin/brand/supprimer/{id}', name: 'app_admin_brand_supprimer', methods: ['POST'])]
    public function supprimer(
        Brand $brand,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Vérification du jeton CSRF
        if ($this->isCsrfTokenValid('supprimer'.$brand->getId(), $request->request->get('_token'))) {

            // Vérifier si des produits sont associés à cette marque
            if ($brand->getProducts()->count() > 0) {

                // La suppression est refusée si des produits existent
                $this->addFlash('error', 'Impossible de supprimer cette marque : des produits lui sont associés.');

            } else {

                // Suppression de la marque
                $manager->remove($brand);
                $manager->flush();

                // Message de confirmation
                $this->addFlash('success', 'La marque a bien été supprimée.');
            }
        }

        return $this->redirectToRoute('app_admin_brand');
    }
}
