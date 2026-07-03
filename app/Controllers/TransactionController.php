<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;

class TransactionController
{
    public function index(): View
    {
        return View::make('transactions/index', [
            'transactions' => [1, 2, 3]
        ]);
    }

    public function uploadTransactionCSV(): View
    {
        return View::make('transactions/upload_transaction_csv');
    }

    public function saveTransactionCSV()
    {
        var_dump($_FILES);
        $filename = $_FILES["file"]["tmp_name"];

        $transactionModel = new Transaction();

        $transaction->saveTransactionCSV();
        // form post data here
        // fgetcsv
        // loop
        // header if successful back to transactions index
    }
}
