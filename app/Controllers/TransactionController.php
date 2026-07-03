<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\View;
use App\Models\Transaction;
use App\Services\TransactionCsvImporter;

class TransactionController
{
    public function index(): View
    {
        $transaction = new Transaction();
        $transactions = $transaction->getTransactions();
        
        return View::make('transactions/index', [
            'transactions' => $transactions,
            'total'        => $transaction->getTransactionsTotal($transactions)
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

        (new TransactionCsvImporter(new Transaction()))->import($_FILES["file"]["tmp_name"]);

        header("Location: /transactions");
        exit;
    }
}
