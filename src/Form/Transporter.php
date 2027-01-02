<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Transporter as TransporterEntity;
use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @psalm-extends AbstractType<TransporterEntity>
 */
final class Transporter extends AbstractType
{
    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                FormGenerics::KEY_ATTRIBUTES => [FormGenerics::KEY_ATTRIBUTES_MAX_LENGTH => 50],
                FormGenerics::KEY_LABEL => 'Naam',
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add('iff_code', IntegerType::class, [
                FormGenerics::KEY_LABEL => 'IFF-code',
                FormGenerics::KEY_REQUIRED => false,
            ]);
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => TransporterEntity::class]);
    }
}
