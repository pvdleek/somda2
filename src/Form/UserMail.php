<?php

declare(strict_types=1);

namespace App\Form;

use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @psalm-extends AbstractType<array<string, mixed>>
 */
final class UserMail extends AbstractType
{
    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $sender_choices = [
            'Verstuur de e-mail met mijn e-mailadres als afzender' => 'direct',
            'Verstuur de e-mail anoniem' => 'anonymous',
        ];
        if ($options['isModerator']) {
            $sender_choices['Verstuur de e-mail als moderator'] = 'moderator';
        }

        $builder
            ->add('senderOption', ChoiceType::class, [
                FormGenerics::KEY_CHOICES => $sender_choices,
                FormGenerics::KEY_DATA => 'direct',
                FormGenerics::KEY_LABEL => 'Kies de afzender',
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add('subject', TextType::class, [
                FormGenerics::KEY_LABEL => 'Geef het onderwerp van jouw bericht',
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add('text', HiddenType::class, [
                FormGenerics::KEY_LABEL => 'Jouw bericht',
                FormGenerics::KEY_REQUIRED => true,
            ]);
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['isModerator' => false]);
    }
}
