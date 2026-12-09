<?php

namespace App\Controller;

use App\Entity\Slider;
use App\Form\SliderType;
use App\Repository\SliderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminSliderController extends AbstractController
{
    // Afficher la liste des sliders
    #[Route('/admin/slider', name: 'app_admin_slider')]
    public function index(SliderRepository $sliderRepository): Response
    {
        // Récupérer tous les sliders
        $sliders = $sliderRepository->findAll();

        // Envoyer les sliders à la vue
        return $this->render('admin_slider/index.html.twig', [
            'sliders' => $sliders,
        ]);
    }

    // Ajouter un slider
    #[Route('/admin/slider/ajouter', name: 'app_admin_slider_ajouter')]
    public function ajouter(
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Création d'un nouveau slider
        $slider = new Slider();

        // Création du formulaire
        $form = $this->createForm(SliderType::class, $slider);

        // Récupération des données envoyées
        $form->handleRequest($request);

        // Vérification du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement du slider
            $manager->persist($slider);
            $manager->flush();

            // Message de confirmation
            $this->addFlash('success', 'Le slider a bien été ajouté.');

            return $this->redirectToRoute('app_admin_slider');
        }

        // Affichage du formulaire
        return $this->render('admin_slider/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Ajouter un slider',
        ]);
    }

    // Modifier un slider
    #[Route('/admin/slider/modifier/{id}', name: 'app_admin_slider_modifier')]
    public function modifier(
        Slider $slider,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Création du formulaire avec le slider existant
        $form = $this->createForm(SliderType::class, $slider);

        // Récupération des données envoyées
        $form->handleRequest($request);

        // Vérification du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement des modifications
            $manager->flush();

            // Message de confirmation
            $this->addFlash('success', 'Le slider a bien été modifié.');

            return $this->redirectToRoute('app_admin_slider');
        }

        // Affichage du formulaire
        return $this->render('admin_slider/form.html.twig', [
            'form' => $form->createView(),
            'titre' => 'Modifier un slider',
        ]);
    }

    // Supprimer un slider
    #[Route('/admin/slider/supprimer/{id}', name: 'app_admin_slider_supprimer', methods: ['POST'])]
    public function supprimer(
        Slider $slider,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        // Vérification du jeton CSRF pour sécuriser la suppression
        if ($this->isCsrfTokenValid('supprimer'.$slider->getId(), $request->request->get('_token'))) {

            // Suppression du slider
            $manager->remove($slider);
            $manager->flush();

            // Message de confirmation
            $this->addFlash('success', 'Le slider a bien été supprimé.');
        }

        return $this->redirectToRoute('app_admin_slider');
    }
}
