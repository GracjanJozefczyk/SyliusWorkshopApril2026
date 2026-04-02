<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Sylius\Component\Customer\Context\CustomerContextInterface;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;

final class ProductSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CustomerContextInterface $context,
    ) {
    }

    public function onProductShow(GenericEvent $event): void
    {
        $response = new RedirectResponse('/');

        $event->setResponse($response);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'sylius.product.show' => 'onProductShow',
        ];
    }
}
