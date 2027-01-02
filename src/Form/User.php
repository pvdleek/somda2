<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User as UserEntity;
use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Regex;

/**
 * @psalm-extends AbstractType<UserEntity>
 */
final class User extends AbstractType
{
    public const string FIELD_EMAIL = 'email';
    public const string FIELD_USERNAME = 'username';
    public const string FIELD_PLAIN_PASSWORD = 'plainPassword';

    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(self::FIELD_EMAIL, TextType::class, [
                FormGenerics::KEY_ATTRIBUTES => [
                    FormGenerics::KEY_ATTRIBUTES_MAX_LENGTH => 255,
                    FormGenerics::KEY_PLACEHOLDER => 'Geef jouw e-mailadres',
                ],
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add(self::FIELD_USERNAME, TextType::class, [
                FormGenerics::KEY_ATTRIBUTES => [
                    FormGenerics::KEY_ATTRIBUTES_MAX_LENGTH => 20,
                    FormGenerics::KEY_PLACEHOLDER => 'Kies een gebruikersnaam',
                ],
                FormGenerics::KEY_CONSTRAINTS => [
                    new Length(max: 20, min: 3, minMessage: 'De gebruikersnaam moet minimaal 3 karakters lang zijn', maxMessage: 'De gebruikersnaam mag maximaal 20 karakters lang zijn'),
                    new Regex(pattern: '/^[a-z0-9-]+$/i', message: 'De gebruikersnaam mag alleen letters, cijfers of een liggend streepje bevatten'),
                ],
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add(self::FIELD_PLAIN_PASSWORD, PasswordType::class, [
                FormGenerics::KEY_ATTRIBUTES => [
                    FormGenerics::KEY_PLACEHOLDER => 'Kies een wachtwoord',
                ],
                FormGenerics::KEY_CONSTRAINTS => [
                    new Length(min: 8, minMessage: 'Het wachtwoord moet minimaal 8 karakters lang zijn'),
                ],
                FormGenerics::KEY_MAPPED => false,
                FormGenerics::KEY_REQUIRED => true,
            ]);
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => UserEntity::class]);
    }
}
