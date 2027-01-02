<?php

declare(strict_types=1);

namespace App\Form;

use App\Generics\FormGenerics;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @psalm-extends AbstractType<array<string, mixed>>
 */
final class ForumPost extends AbstractType
{
    private const string QUOTE_HTML = '<blockquote><strong>Quote</strong><br />%s (%s):<hr />%s<hr /></blockquote><br />';

    public const string FIELD_EDIT_AS_MODERATOR = 'editAsModerator';
    public const string FIELD_TITLE = 'title';
    public const string FIELD_DISCUSSION = 'discussion';
    public const string FIELD_TIMESTAMP = 'timestamp';

    public const string OPTION_QUOTED_POST = 'quotedPost';
    public const string OPTION_EDITED_POST = 'editedPost';

    #[\Override]
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $data = '';
        if (null !== $options[self::OPTION_QUOTED_POST]) {
            $data = \sprintf(
                self::QUOTE_HTML,
                $options[self::OPTION_QUOTED_POST]->author->username,
                $options[self::OPTION_QUOTED_POST]->timestamp->format('d-m-Y H:i:s'),
                $options[self::OPTION_QUOTED_POST]->text->text
            );
        } elseif (null !== $options[self::OPTION_EDITED_POST]) {
            $data = $options[self::OPTION_EDITED_POST]->text->text;
        }

        $builder
            ->add('text', HiddenType::class, [
                FormGenerics::KEY_DATA => $data,
                FormGenerics::KEY_LABEL => 'Jouw reactie',
                FormGenerics::KEY_REQUIRED => true,
            ])
            ->add('signature_on', CheckboxType::class, [
                FormGenerics::KEY_LABEL => 'Handtekening gebruiken',
                FormGenerics::KEY_REQUIRED => false,
            ]);

        if (null !== $options[self::OPTION_EDITED_POST]) {
            $builder->add('edit_reason', TextType::class, [
                FormGenerics::KEY_LABEL => 'Reden voor bewerking (optioneel)',
                FormGenerics::KEY_REQUIRED => false,
            ]);
        }
    }

    #[\Override]
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([self::OPTION_QUOTED_POST => null, self::OPTION_EDITED_POST => null]);
    }
}
