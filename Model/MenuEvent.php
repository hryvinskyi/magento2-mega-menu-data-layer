<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuDataLayer\Model;

use Hryvinskyi\DataLayerApi\Api\Data\EventInterfaceFactory;
use Hryvinskyi\DataLayerApi\Api\EventDispatcherInterface;
use Hryvinskyi\MegaMenuFrontend\Api\ClickPublisherInterface;

class MenuEvent implements ClickPublisherInterface
{
    /**
     * @param EventInterfaceFactory $events
     * @param EventDispatcherInterface $dispatcher
     */
    public function __construct(
        private readonly EventInterfaceFactory $events,
        private readonly EventDispatcherInterface $dispatcher
    ) {
    }

    /**
     * @inheritDoc
     */
    public function publish(int $storeId, string $title, string $place, int $version): void
    {
        $this->dispatcher->dispatch($this->events->create([
            'name' => 'menu_click',
            'ecommerce' => false,
            'parameters' => [
                'menu_title' => $title,
                'menu_place' => $place,
                'menu_version' => $version,
            ],
        ]), $storeId);
    }
}
