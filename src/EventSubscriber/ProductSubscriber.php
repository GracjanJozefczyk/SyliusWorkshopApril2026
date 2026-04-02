<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Sylius\Component\Core\Context\ShopperContextInterface;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class ProductSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private ShopperContextInterface $shopperContext,
    ) {
    }

    public function onProductShow(GenericEvent $event): void
    {

        dump([
            'customer' => $this->shopperContext->getCustomer(),
            'channel' => $this->shopperContext->getChannel(),
            'locale' => $this->shopperContext->getLocaleCode(),
            'currency' => $this->shopperContext->getCurrencyCode(),
        ]);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'sylius.product.show' => 'onProductShow',
        ];
    }
}
