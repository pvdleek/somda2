<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Characteristic as CharacteristicEntity;
use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @psalm-extends AbstractType<CharacteristicEntity>
 */
final class Characteristic extends AbstractType
{
    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                FormGenerics::KEY_ATTRIBUTES => [FormGenerics::KEY_ATTRIBUTES_MAX_LENGTH => 5],
                FormGenerics::KEY_LABEL => 'Naam',
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add('description', TextType::class, [
                FormGenerics::KEY_ATTRIBUTES => [FormGenerics::KEY_ATTRIBUTES_MAX_LENGTH => 25],
                FormGenerics::KEY_LABEL => 'Omschrijving',
                FormGenerics::KEY_REQUIRED => true,
            ]);
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => CharacteristicEntity::class]);
    }
}
