<?php

namespace App\Controller;

use App\Repository\SliderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminSliderController extends AbstractController
{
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
}
