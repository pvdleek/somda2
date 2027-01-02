<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;

/**
 * Health check for the load balancer: reports unavailable while stop.txt exists (created by the deploy script to drain
 * traffic before the container is replaced)
 */
final class HealthCheckController
{
    private const array HEADERS = [
        'Content-Type' => 'text/plain',
        'Cache-Control' => 'no-store',
    ];

    public function __construct(
        #[Autowire('%kernel.project_dir%/html/stop.txt')]
        private readonly string $stop_file_path,
    ) {
    }

    public function indexAction(): Response
    {
        if (\file_exists($this->stop_file_path)) {
            return new Response('maintenance', Response::HTTP_SERVICE_UNAVAILABLE, self::HEADERS);
        }

        return new Response('OK', Response::HTTP_OK, self::HEADERS);
    }
}
