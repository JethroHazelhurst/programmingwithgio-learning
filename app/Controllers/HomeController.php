<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use App\App;
use App\Services\InvoiceService;

class HomeController
{
    public function index(): View
    {
        $invoice = App::container()->get(InvoiceService::class);
        return View::make('index');
    }
}
