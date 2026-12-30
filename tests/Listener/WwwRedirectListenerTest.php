<?php
declare(strict_types=1);

namespace App\Tests\Listener;

use App\Listener\WwwRedirectListener;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

class WwwRedirectListenerTest extends TestCase
{
    public function testWwwIsRedirectedWithPathAndQuery(): void
    {
        $response = $this->handle('http://www.somda.nl/forum/?a=1')->getResponse();

        $this->assertNotNull($response);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://somda.nl/forum/?a=1', $response->headers->get('Location'));
    }

    public function testOtherHostIsNotRedirected(): void
    {
        $this->assertNull($this->handle('http://somda.nl/forum/')->getResponse());
    }

    private function handle(string $url): RequestEvent
    {
        $event = new RequestEvent(
            $this->createMock(HttpKernelInterface::class),
            Request::create($url),
            HttpKernelInterface::MAIN_REQUEST
        );
        (new WwwRedirectListener())->onKernelRequest($event);

        return $event;
    }
}
