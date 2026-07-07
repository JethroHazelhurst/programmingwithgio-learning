<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use App\Services\InvoiceService;

class HomeController
{
    public function __construct(private InvoiceService $invoice)
    {
    }

    public function index(): View
    {
        $invoice = $this->invoice->process([], 25);

        var_dump($invoice);
    
        return View::make('index');
    }
}
