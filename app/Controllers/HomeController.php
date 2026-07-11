<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\Attributes\Put;
use App\Attributes\Route;
use App\Enums\HttpMethod;
use App\Services\InvoiceService;
use App\View;

class HomeController
{
    public function __construct(private InvoiceService $invoice)
    {
    }

    #[Get('/')]
    #[Route('/home', HttpMethod::Head)]
    public function index(): View
    {
        $invoice = $this->invoice->process([], 25);

        var_dump($invoice);
    
        return View::make('index');
    }

    #[Post('/', 'post')]
    public function store()
    {

    }

    #[Put('/', 'put')]
    public function update()
    {

    }
}
