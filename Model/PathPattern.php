<?php
/**
 * Copyright © Meetanshi. All rights reserved.
 */
declare(strict_types=1);

namespace Meetanshi\CookieNotice\Model;

/**
 * Rules for the "Hide on These Pages" URL paths.
 *
 * A path starts with "/", uses only URL path characters, may use "*" as a wildcard and is at most
 * 200 characters long.
 */
class PathPattern
{
    public const REGEX = '#^/[A-Za-z0-9_\-./*~%+]{0,199}$#';

    public const MAX_LINES = 50;
}
