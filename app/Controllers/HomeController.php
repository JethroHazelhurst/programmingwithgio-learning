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
    // public function __construct(private InvoiceService $invoice)
    // {
    // }

    #[Get('/')]
    #[Route('/home', HttpMethod::Head)]
    public function index(): View
    {
        $var = 123;

        if ($var === 321) {
            echo "true";
            die;
        }

        return View::make('index', [
            'var' => $var
        ]);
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
