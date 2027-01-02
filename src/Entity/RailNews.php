<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\RailNewsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RailNewsRepository::class)]
#[ORM\Index(name: 'idx_sns_spoor_nieuws__actief_gekeurd_timestamp', columns: ['sns_actief', 'sns_gekeurd', 'sns_timestamp'])]
#[ORM\Index(name: 'idx_sns_spoor_nieuws__url', columns: ['sns_url'])]
final class RailNews
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'sns_id', nullable: false, options: ['unsigned' => true])]
    public ?int $id = null;

    #[ORM\Column(name: 'sns_titel', length: 255, nullable: false, options: ['default' => ''])]
    public string $title = '';

    #[ORM\Column(name: 'sns_url', length: 255, nullable: false, options: ['default' => ''])]
    public string $url = '';

    #[ORM\Column(name: 'sns_introductie', type: 'text', nullable: false, options: ['default' => ''])]
    public string $introduction = '';

    #[ORM\Column(name: 'sns_timestamp', type: 'datetime', nullable: true)]
    public ?\DateTime $timestamp = null;

    #[ORM\Column(name: 'sns_gekeurd', nullable: false, options: ['default' => false])]
    public bool $approved = false;

    #[ORM\Column(name: 'sns_actief', nullable: false, options: ['default' => true])]
    public bool $active = true;

    #[ORM\Column(name: 'sns_bijwerken_ok', nullable: false, options: ['default' => true])]
    public bool $automatic_updates = true;

    #[ORM\ManyToOne(targetEntity: RailNewsSource::class, inversedBy: 'news')]
    #[ORM\JoinColumn(name: 'sns_snb_id', referencedColumnName: 'snb_id')]
    public ?RailNewsSource $source = null;

    public function getLogo(): string
    {
        if (null === $this->source) {
            return '';
        }
        $image_size = \getimagesize(__DIR__.'/../../html/images/news-logos/'.$this->source->logo);
        if (false === $image_size) {
            return '';
        }

        [$width, $height] = $this->resizeImage([$image_size[0], $image_size[1]], [500, 25]);
        return '<a href="http://'.$this->source->url.'/" target="_blank"><img alt="' .
            $this->source->description.'" src="/images/news-logos/' .
            $this->source->logo.'" height="'.$height.'" width="'.$width.'"  /></a>';
    }

    /**
     * This function calculates thumbnail width and height for an image
     * @param array{0: int, 1: int} $current_sizes - an array with 2 values: 0 = width, 1 = height
     * @param array{0: int, 1: int} $max_sizes - an array with 2 values: 0 = width, 1 = height
     * @return array{0: int, 1: int} - an array with 2 values: 0 = width, 1 = height
     */
    private function resizeImage(array $current_sizes, array $max_sizes): array
    {
        if (($current_sizes[0] <= $max_sizes[0]) && ($current_sizes[1] <= $max_sizes[1])) {
            return [$current_sizes[0], $current_sizes[1]];
        }

        $x_ratio = (float) ($max_sizes[0] / $current_sizes[0]);
        $new_height = $x_ratio * (float) $current_sizes[1];
        if ($new_height < (float) $max_sizes[1]) {
            return [$max_sizes[0], (int) \ceil($new_height)];
        }

        $y_ratio = (float) ($max_sizes[1] / $current_sizes[1]);
        return [(int) \ceil($y_ratio * (float) $current_sizes[0]), $max_sizes[1]];
    }
}
