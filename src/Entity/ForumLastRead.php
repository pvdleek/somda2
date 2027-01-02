<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Mapping for the forum_last_read table, which is only accessed via native SQL in the forum repositories.
 * Plain columns (no associations) are used on purpose, so no foreign keys are generated for this table.
 */
#[ORM\Entity]
#[ORM\Table(name: 'forum_last_read')]
final class ForumLastRead
{
    #[ORM\Id]
    #[ORM\Column(name: 'uid', type: 'integer', nullable: false, options: ['unsigned' => true])]
    public int $user_id = 0;

    #[ORM\Id]
    #[ORM\Column(name: 'discussionid', type: 'integer', nullable: false, options: ['unsigned' => true])]
    public int $discussion_id = 0;

    #[ORM\Column(name: 'postid', type: 'bigint', nullable: false, options: ['unsigned' => true])]
    public int $post_id = 0;
}
