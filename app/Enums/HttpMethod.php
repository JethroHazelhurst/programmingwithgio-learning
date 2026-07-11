<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * This is a backed enum
 */
enum HttpMethod: string
{
    case Get = 'get';
    case Post = 'post';
    case Put = 'put';
    case Head = 'head';
}