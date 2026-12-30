<?php
declare(strict_types=1);

namespace App\Tests\Controller;

use App\Controller\HealthCheckController;
use PHPUnit\Framework\TestCase;

class HealthCheckControllerTest extends TestCase
{
    public function testAvailableWithoutStopFile(): void
    {
        $response = (new HealthCheckController(__DIR__.'/does-not-exist.txt'))->indexAction();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('OK', $response->getContent());
    }

    public function testUnavailableWithStopFile(): void
    {
        $response = (new HealthCheckController(__FILE__))->indexAction();

        $this->assertSame(503, $response->getStatusCode());
    }
}
