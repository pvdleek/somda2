<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
final class ForumPostLog
{
    public const int ACTION_POST_NEW = 0;
    public const int ACTION_POST_EDIT = 1;
    public const array ACTION_VALUES = [self::ACTION_POST_NEW, self::ACTION_POST_EDIT];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: false, options: ['unsigned' => true])]
    public ?int $id = null;

    #[ORM\ManyToOne(targetEntity: ForumPost::class, inversedBy: 'logs')]
    #[ORM\JoinColumn(name: 'postid', referencedColumnName: 'postid')]
    public ?ForumPost $post = null;

    #[ORM\Column(name: 'actie', type: 'smallint', nullable: false, options: ['default' => self::ACTION_POST_NEW, 'unsigned' => true])]
    #[Assert\Choice(choices: ForumPostLog::ACTION_VALUES)]
    public int $action = self::ACTION_POST_NEW;
}
