<?php

declare(strict_types=1);

namespace App\Model;

use Symfony\Component\Validator\Constraints as Assert;

final class StatisticBusiest
{
    public const int TYPE_PAGE_VIEWS = 0;
    public const int TYPE_SPOTS = 1;
    public const int TYPE_POSTS = 2;
    public const array TYPE_VALUES = [self::TYPE_PAGE_VIEWS, self::TYPE_SPOTS, self::TYPE_POSTS];

    #[Assert\Choice(choices: self::TYPE_VALUES)]
    public ?int $type = null;

    public ?\DateTime $timestamp = null;

    public int $number = 0;

    public function __construct(int $type)
    {
        $this->type = $type;
    }
}
