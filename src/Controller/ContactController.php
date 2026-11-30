<?php

namespace App\Controller;

use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $manager,
        ValidatorInterface $validator,
        HttpClientInterface $client
    ): Response {

        // Si le formulaire est envoyé
        if ($request->isMethod('POST')) {

            // Récupération des informations du formulaire
            $nom = trim((string) $request->request->get('nom', ''));
            $prenom = trim((string) $request->request->get('prenom', ''));
            $email = trim((string) $request->request->get('email', ''));
            $telephone = trim((string) $request->request->get('telephone', ''));
            $message = trim((string) $request->request->get('message', ''));

            // Vérification des champs obligatoires
            if ($nom === '' || $prenom === '' || $message === '') {
                $this->addFlash('error', 'Veuillez remplir les champs obligatoires.');
                return $this->redirectToRoute('app_contact');
            }

            // Il faut au moins un email ou un téléphone
            if ($email === '' && $telephone === '') {
                $this->addFlash('error', 'Veuillez renseigner un email ou un téléphone.');
                return $this->redirectToRoute('app_contact');
            }

            // Création du contact
            $contact = new Contact();
            $contact->setLastName($nom);
            $contact->setFirstName($prenom);
            $contact->setEmail($email ?: null);
            $contact->setPhone($telephone ?: null);
            $contact->setMessage($message);

            // Vérification des contraintes de validation
            $erreurs = $validator->validate($contact);

            if (count($erreurs) > 0) {
                $this->addFlash('error', 'Les informations saisies sont invalides.');
                return $this->redirectToRoute('app_contact');
            }

            // Enregistrement dans la base de données
            $manager->persist($contact);
            $manager->flush();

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

            return $this->redirectToRoute('app_contact');
        }

        // Affichage de la page
        return $this->render('contact/index.html.twig');
    }
}