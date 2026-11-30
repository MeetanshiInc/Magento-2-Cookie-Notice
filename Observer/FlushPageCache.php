<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Observer;

use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\PageCache\Model\Cache\Type as PageCacheType;

/**
 * Clears the full page cache when the Cookie Notice settings are saved.
 *
 * The notice is part of the cached page, so without this a visitor keeps seeing the old notice (or still sees it
 * after it was disabled) until someone flushes the cache by hand.
 */
class FlushPageCache implements ObserverInterface
{
    /**
     * @var TypeListInterface
     */
    private TypeListInterface $cacheTypeList;

    /**
     * @param TypeListInterface $cacheTypeList
     */
    public function __construct(TypeListInterface $cacheTypeList)
    {
        $this->cacheTypeList = $cacheTypeList;
    }

    /**
     * Clear the full page cache. The event data is not needed, but the interface requires the parameter.
     *
     * @param Observer $observer
     * @return void
     * @SuppressWarnings("PHPMD.UnusedFormalParameter")
     */
    public function execute(Observer $observer): void
    {
        $this->cacheTypeList->cleanType(PageCacheType::TYPE_IDENTIFIER);
    }
}
