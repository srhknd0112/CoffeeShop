<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champ nom
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'required' => true,
            ])

            // Champ prénom
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'required' => true,
            ])

            // Champ email facultatif
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
                'required' => false,
            ])

            // Champ téléphone facultatif
            ->add('phone', TextType::class, [
                'label' => 'Téléphone',
                'required' => false,
            ])

            // Champ message
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Le formulaire utilise l'entité Contact
            'data_class' => Contact::class,
        ]);
    }
}
