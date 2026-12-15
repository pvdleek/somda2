<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'somda_karakteristiek')]
#[ORM\UniqueConstraint(name: 'unq_somda_karakteristiek__naam', columns: ['naam'])]
#[UniqueEntity(fields: ['name'], message: 'Er bestaat al een karakteristiek met deze naam')]
class Characteristic
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'karakteristiek_id', type: 'smallint', options: ['unsigned' => true])]
    public ?int $id = null;

    #[ORM\Column(name: 'naam', length: 5, nullable: false, options: ['default' => ''])]
    #[Assert\NotBlank(message: 'De naam is verplicht')]
    #[Assert\Length(max: 5, maxMessage: 'De naam mag maximaal 5 tekens zijn')]
    public string $name = '';

    #[ORM\Column(name: 'omschrijving', length: 25, nullable: false, options: ['default' => ''])]
    #[Assert\NotBlank(message: 'De omschrijving is verplicht')]
    #[Assert\Length(max: 25, maxMessage: 'De omschrijving mag maximaal 25 tekens zijn')]
    public string $description = '';
}
