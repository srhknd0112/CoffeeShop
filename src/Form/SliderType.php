<?php

namespace App\Form;

use App\Entity\Slider;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class SliderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Titre obligatoire
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'required' => true,
            ])

            // Contenu obligatoire
            ->add('content', TextareaType::class, [
                'label' => 'Contenu',
                'required' => true,
            ])

            // Titre du bouton facultatif
            ->add('button_text', TextType::class, [
                'label' => 'Titre du bouton',
                'required' => false,
            ])

            // Lien du bouton facultatif
            ->add('button_link', TextType::class, [
                'label' => 'Lien du bouton',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Association du formulaire avec l'entité Slider
            'data_class' => Slider::class,
        ]);
    }
}
