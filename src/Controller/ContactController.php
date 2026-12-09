<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $manager,
        HttpClientInterface $client
    ): Response {

        // Création d'un nouveau contact
        $contact = new Contact();

        // Création du formulaire à partir de ContactType
        $form = $this->createForm(ContactType::class, $contact);

        // Récupération et traitement des données envoyées
        $form->handleRequest($request);

        // Vérification de l'envoi et de la validité du formulaire
        if ($form->isSubmitted() && $form->isValid()) {

            // Enregistrement du contact dans la base de données
            $manager->persist($contact);
            $manager->flush();

            // Récupération des informations du contact
            $nom = $contact->getLastName();
            $prenom = $contact->getFirstName();
            $email = $contact->getEmail() ?? '';
            $telephone = $contact->getPhone() ?? '';
            $message = $contact->getMessage();

            // Envoi du message par Formspree
            try {
                $response = $client->request('POST', 'https://formspree.io/f/xwlozjpl', [
                    'body' => [
                        '_subject' => 'Nouveau message - Coffee Shop',
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'email' => $email,
                        'telephone' => $telephone,
                        'message' => $message,
                    ],
                ]);

                // Vérification de la réponse de Formspree
                if ($response->getStatusCode() >= 400) {
                    throw new \RuntimeException('Erreur lors de l’envoi.');
                }

                $this->addFlash('success', 'Votre message a bien été envoyé.');

            } catch (\Exception $e) {
                $this->addFlash('error', 'Votre message est enregistré, mais son envoi par email a échoué.');
            }

            // Redirection après l'envoi du formulaire
            return $this->redirectToRoute('app_contact');
        }

        // Affichage de la page avec le formulaire
        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
