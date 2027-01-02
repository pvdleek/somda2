<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ForumDiscussion;
use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @psalm-extends AbstractType<ForumDiscussion>
 */
final class ForumDiscussionCombine extends AbstractType
{
    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('title', TextType::class, [
            FormGenerics::KEY_LABEL => 'Geef de titel van de gecombineerde discussie',
            FormGenerics::KEY_REQUIRED => true,
        ]);
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ForumDiscussion::class]);
    }
}
