<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\App;
use App\View;
use App\Models\Transaction;

class TransactionController
{
    public function index(): View
    {
        $transactions = (new Transaction)->getTransactions();

        $total = array_sum(array_map(
            fn ($transaction) => (float) $transaction['transaction_amount'],
            $transactions
        ));

        return View::make('transactions/index', [
            'transactions' => $transactions,
            'total'        => $total,
        ]);
    }

    public function uploadTransactionCSV(): View
    {
        return View::make('transactions/upload_transaction_csv');
    }

    public function saveTransactionCSV()
    {
        if (!isset($_FILES["file"]) || $_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
            die("CSV upload failed.");
        }

        $filename = $_FILES["file"]["tmp_name"];

        (new Transaction())->importCSV($filename);

        header("Location: /transactions");
        exit;
    }
}
