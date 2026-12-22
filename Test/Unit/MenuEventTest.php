<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuDataLayer\Test\Unit;

use Hryvinskyi\DataLayerApi\Api\Data\EventInterface;
use Hryvinskyi\DataLayerApi\Api\Data\EventInterfaceFactory;
use Hryvinskyi\DataLayerApi\Api\EventDispatcherInterface;
use Hryvinskyi\MegaMenuDataLayer\Model\MenuEvent;
use PHPUnit\Framework\TestCase;

class MenuEventTest extends TestCase
{
    public function testTheStoreReceivesOneNonCommerceEventWithOnlyTheTitlePlaceAndVersion(): void
    {
        $event = $this->createStub(EventInterface::class);
        $factory = $this->createMock(EventInterfaceFactory::class);
        $factory->expects(self::once())->method('create')->with([
            'name' => 'menu_click',
            'ecommerce' => false,
            'parameters' => ['menu_title' => 'Totes', 'menu_place' => 'Gear / Bags', 'menu_version' => 51],
        ])->willReturn($event);
        $dispatcher = $this->createMock(EventDispatcherInterface::class);
        $dispatcher->expects(self::once())->method('dispatch')->with($event, 2);
        (new MenuEvent($factory, $dispatcher))->publish(2, 'Totes', 'Gear / Bags', 51);
    }
}
