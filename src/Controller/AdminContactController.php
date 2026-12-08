<?php

namespace App\Controller;


use App\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminContactController extends AbstractController
{
    #[Route('/admin/contact', name: 'app_admin_contact')]
    public function index(ContactRepository $contactRepository): Response
    {
        // Récupérer toutes les demandes de contact
        $contacts = $contactRepository->findAll();

        // Envoyer les contacts à la vue
        return $this->render('admin_contact/index.html.twig', [
            'contacts' => $contacts,
        ]);
    }
}
