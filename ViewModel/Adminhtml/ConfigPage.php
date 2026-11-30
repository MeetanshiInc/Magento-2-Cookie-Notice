<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\ViewModel\Adminhtml;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Tells the admin template whether the Cookie Notice configuration page is open.
 */
class ConfigPage implements ArgumentInterface
{
    private const SECTION = 'cookienotice';

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @param RequestInterface $request
     */
    public function __construct(RequestInterface $request)
    {
        $this->request = $request;
    }

    /**
     * Check whether the Cookie Notice configuration section is being shown.
     *
     * @return bool
     */
    public function isCookieNoticeSection(): bool
    {
        return $this->request->getParam('section') === self::SECTION;
    }
}
