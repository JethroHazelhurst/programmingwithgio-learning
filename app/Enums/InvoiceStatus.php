<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * This is a backed enum
 */
enum InvoiceStatus: int
{
    case Pending = 0;
    case Paid = 1;
    case Void = 2;
    case Failed = 3;

    // public const PENDING = 0;
    // public const PAID    = 1;
    // public const VOID    = 2;
    // public const FAILED  = 3;
    
    // public static function all(): array
    // {
    //     return [
    //         self::PENDING,
    //         self::PAID,
    //         self::VOID,
    //         self::FAILED
    //     ];
    // }

    public function toString(): string
    {
        return match($this) {
            self::Paid => 'Paid',
            self::Failed => 'Failed',
            self::Void => 'Void',
            default => 'Pending'
        };
    }
}