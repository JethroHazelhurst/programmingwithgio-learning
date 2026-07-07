<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\Container\NotFoundException;
use Psr\Container\ContainerInterface;

class Container implements ContainerInterface
{
    private array $entries = [];

    // $id would be "App\Services\InvoiceService"
    public function get(string $id)
    {
        if (! $this->has($id)) {
            throw new NotFoundException('Class "' . $id . '" has no binding');
        }

        $entry = $this->entries[$id];

        echo "<pre>";
        var_dump($entry);
        echo "</pre>";

        return $entry($this); // This runs the stored closure
        // e.g.
        // function(Container $c) {
        //     return new InvoiceService(
        //         $c->get(SalesTaxService::class),
        //         $c->get(PaymentService::class),
        //         $c->get(EmailService::class)
        //     );
        // }
    }

    public function has(string $id): bool
    {
        return isset($this->entries[$id]);
    }

    // here callable is an anonymous closure
    public function set(string $id, callable $concrete)
    {
        $this->entries[$id] = $concrete;
    }
}