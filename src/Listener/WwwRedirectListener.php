<?php

declare(strict_types=1);

namespace App\Listener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class WwwRedirectListener implements EventSubscriberInterface
{
    private const string MAIN_DOMAIN = 'somda.nl';

    #[\Override]
    public static function getSubscribedEvents(): array
    {
        // Before the router (32), so unknown paths are redirected as well
        return [KernelEvents::REQUEST => ['onKernelRequest', 64]];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest() || 'www.'.self::MAIN_DOMAIN !== $event->getRequest()->getHost()) {
            return;
        }

        $event->setResponse(new RedirectResponse(
            'https://'.self::MAIN_DOMAIN.$event->getRequest()->getRequestUri(),
            Response::HTTP_MOVED_PERMANENTLY
        ));
    }
}
