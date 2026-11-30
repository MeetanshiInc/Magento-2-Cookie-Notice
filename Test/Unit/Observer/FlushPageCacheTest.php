<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Test\Unit\Observer;

use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Event\Observer;
use Meetanshi\CookieNotice\Observer\FlushPageCache;
use PHPUnit\Framework\TestCase;

class FlushPageCacheTest extends TestCase
{
    /**
     * Saving the settings clears the full page cache and nothing else.
     *
     * @return void
     */
    public function testExecuteCleansTheFullPageCache(): void
    {
        $cacheTypeList = $this->createMock(TypeListInterface::class);
        $cacheTypeList->expects($this->once())->method('cleanType')->with('full_page');
        $cacheTypeList->expects($this->never())->method('invalidate');

        (new FlushPageCache($cacheTypeList))->execute(new Observer());
    }
}
