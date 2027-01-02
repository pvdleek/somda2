<?php

declare(strict_types=1);

namespace App\Twig;

use App\Helpers\DateHelper;
use App\Helpers\ForumHelper;
use App\Helpers\RouteOperationDaysHelper;
use App\Helpers\SpotHelper;
use App\Helpers\UserDisplayHelper;
use App\Traits\DateTrait;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

final class AppExtension extends AbstractExtension
{
    use DateTrait;

    #[\Override]
    public function getFilters(): array
    {
        return [
            new TwigFilter('chr', 'chr'),
            new TwigFilter('displayUser', [UserDisplayHelper::class, 'getDisplayUser']),
            new TwigFilter('displayDateTime', [DateHelper::class, 'getDisplayDate']),
            new TwigFilter('displayTime', [$this, 'timeDatabaseToDisplay']),
            new TwigFilter('displayForumPost', [ForumHelper::class, 'getDisplayForumPost']),
            new TwigFilter('displaySpot', [SpotHelper::class, 'getDisplaySpot']),
            new TwigFilter('displayRouteOperationDays', [RouteOperationDaysHelper::class, 'getDisplay']),
            new TwigFilter('fileTimestamp', [$this, 'fileTimestampFilter']),
            new TwigFilter('websiteRootUrl', [$this, 'websiteRootUrlFilter']),
        ];
    }

    public function fileTimestampFilter(string $filename): string
    {
        return (string) \filemtime(__DIR__.'/../../html/'.$filename);
    }

    /**
     * Returns only the scheme and host of a website (e.g. "https://www.example.nl/"),
     * or null when the given value is not a valid http(s) website link
     */
    public function websiteRootUrlFilter(?string $website): ?string
    {
        $website = \trim((string) $website);
        if ($website === '') {
            return null;
        }
        if (!\preg_match('~^[a-z][a-z0-9+.-]*://~i', $website)) {
            $website = 'http://'.$website;
        }
        if (\filter_var($website, \FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = \parse_url($website);
        $scheme = \strtolower($parts['scheme'] ?? '');
        $host = \strtolower($parts['host'] ?? '');
        if (!\in_array($scheme, ['http', 'https'], true)
            || isset($parts['user'])
            || isset($parts['pass'])
            || !\str_contains($host, '.')
            || \filter_var($host, \FILTER_VALIDATE_IP) !== false
            || \filter_var($host, \FILTER_VALIDATE_DOMAIN, \FILTER_FLAG_HOSTNAME) === false
        ) {
            return null;
        }

        return $scheme.'://'.$host.'/';
    }
}
