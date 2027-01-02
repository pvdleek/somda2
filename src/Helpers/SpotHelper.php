<?php

namespace App\Helpers;

use App\Entity\Location;
use App\Entity\Position;
use App\Entity\Route;
use App\Entity\Spot;
use App\Entity\Train;
use App\Generics\DateGenerics;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Extension\RuntimeExtensionInterface;

final class SpotHelper implements RuntimeExtensionInterface
{
    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function getDisplaySpot(Spot $spot, bool $no_html = false): string
    {
        if (null === $spot->train || null === $spot->route || null === $spot->position
            || null === $spot->location || null === $spot->spot_date
        ) {
            return '';
        }

        if (\is_numeric($spot->route->number)) {
            $translation = 'spot.display.numeric';
        } elseif ($spot->route->number === Route::SPECIAL_NO_SERVICE) {
            $translation = 'spot.display.noService';
        } elseif (\in_array($spot->route->number, Route::SPECIAL_EXTRA_SERVICE, true)) {
            $translation = 'spot.display.extraService';
        } elseif ($spot->route->number === Route::SPECIAL_MEASURING) {
            $translation = 'spot.display.measuring';
        } elseif ($spot->route->number === Route::SPECIAL_CHECKING) {
            $translation = 'spot.display.checking';
        } else {
            $translation = 'spot.display.numeric';
        }

        return \sprintf(
            $this->translator->trans($translation),
            $this->getDisplayTrain($spot->train),
            $this->getDisplayDate($spot->spot_date),
            $this->getDisplayLocation($spot->location, $no_html),
            $this->getDisplayRoute($spot->route, $spot->position)
        );
    }

    private function getDisplayTrain(Train $train): string
    {
        if (null !== $train->name_pattern) {
            return $train->name_pattern->name.' '.$train->number;
        }
        
        return $train->number;
    }

    private function getDisplayDate(\DateTime $date_time): string
    {
        if ($date_time->format(DateGenerics::DATE_FORMAT_DATABASE) === date(DateGenerics::DATE_FORMAT_DATABASE)) {
            return $this->translator->trans('general.date.today');
        }

        return $date_time->format(DateGenerics::DATE_FORMAT);
    }

    private function getDisplayLocation(Location $location, bool $no_html): string
    {
        if ($no_html) {
            return $location->name;
        }

        return '<span title="'.$location->description.'">'.$location->name.'</span>';
    }

    private function getDisplayRoute(Route $route, Position $position): string
    {
        if (\strlen($position->name) > 0) {
            return $route->number.'('.$position->name.')';
        }

        return $route->number;
    }
}
