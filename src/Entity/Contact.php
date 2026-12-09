<?php

namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

// Déclaration de l'entité Contact
// Callback permet de vérifier une règle concernant plusieurs propriétés
#[ORM\Entity(repositoryClass: ContactRepository::class)]
#[Assert\Callback(callback: 'validateContact')]
class Contact
{
    // Identifiant unique du contact
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Nom obligatoire : uniquement des lettres, espaces,
    // apostrophes et tirets, avec 255 caractères maximum
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le nom ne doit pas dépasser 255 caractères.'
    )]
    #[Assert\Regex(
        pattern: "/^[\p{L}]+(?:[ '-][\p{L}]+)*$/u",
        message: 'Le nom doit contenir uniquement des lettres.'
    )]
    private ?string $lastName = null;

    // Prénom obligatoire avec les mêmes règles que le nom
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le prénom ne doit pas dépasser 255 caractères.'
    )]
    #[Assert\Regex(
        pattern: "/^[\p{L}]+(?:[ '-][\p{L}]+)*$/u",
        message: 'Le prénom doit contenir uniquement des lettres.'
    )]
    private ?string $firstName = null;

    // Email facultatif, mais doit être valide s'il est renseigné
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Veuillez saisir une adresse email valide.')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'L email ne doit pas dépasser 255 caractères.'
    )]
    private ?string $email = null;

    // Téléphone facultatif, uniquement composé de chiffres
    // et limité à 10 caractères
    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(
        max: 10,
        maxMessage: 'Le téléphone ne doit pas dépasser 10 chiffres.'
    )]
    #[Assert\Regex(
        pattern: '/^[0-9]*$/',
        message: 'Le téléphone doit contenir uniquement des chiffres.'
    )]
    private ?string $phone = null;

    // Message obligatoire, limité à 1000 caractères
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le message est obligatoire.')]
    #[Assert\Length(
        max: 1000,
        maxMessage: 'Le message ne doit pas dépasser 1000 caractères.'
    )]
    private ?string $message = null;

    // Validation globale :
    // Au moins un email ou un numéro de téléphone doit être renseigné
    public function validateContact(ExecutionContextInterface $context): void
    {
        if (
            empty(trim($this->email ?? '')) &&
            empty(trim($this->phone ?? ''))
        ) {
            $context->buildViolation(
                'Veuillez renseigner un email ou un téléphone.'
            )
                ->atPath('email')
                ->addViolation();
        }
    }

    // Récupérer l'identifiant
    public function getId(): ?int
    {
        return $this->id;
    }

    // Récupérer le nom
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    // Modifier le nom
    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    // Récupérer le prénom
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    // Modifier le prénom
    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    // Récupérer l'email
    public function getEmail(): ?string
    {
        return $this->email;
    }

    // Modifier l'email
    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    // Récupérer le téléphone
    public function getPhone(): ?string
    {
        return $this->phone;
    }

    // Modifier le téléphone
    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    // Récupérer le message
    public function getMessage(): ?string
    {
        return $this->message;
    }

    // Modifier le message
    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }
}
