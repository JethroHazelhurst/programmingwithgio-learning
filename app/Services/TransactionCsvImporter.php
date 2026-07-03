<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Transaction;

class TransactionCsvImporter
{
    public function __construct(
        private Transaction $transactionModel
    ) {
    }

    public function import(string $filename): void
    {
        if (($file = fopen($filename, "r")) === false) {
            die("Unable to open uploaded CSV file.");
        }

        // Skip header row
        fgetcsv($file, 10000, ",");

        while (($data = fgetcsv($file, 10000, ",")) !== false) {
            $transaction = $this->formatRow($data);

            $this->transactionModel->create($transaction);
        }

        fclose($file);
    }

    private function formatRow(array $data): array
    {
        $transaction_date        = $data[0] ?? null;
        $transaction_check       = $data[1] ?? null;
        $transaction_description = $data[2] ?? null;
        $transaction_amount      = $data[3] ?? null;

        if ($transaction_date !== null && trim($transaction_date) !== '') {
            $date = \DateTime::createFromFormat('m/d/Y', trim($transaction_date));
            $transaction_date = $date ? $date->format('Y-m-d') : null;
        }

        if ($transaction_check !== null) {
            $transaction_check = trim($transaction_check);
            $transaction_check = $transaction_check === '' ? null : (int) $transaction_check;
        }

        if ($transaction_amount !== null) {
            $transaction_amount = str_replace(['$', ','], '', $transaction_amount);
            $transaction_amount = trim($transaction_amount);
            $transaction_amount = $transaction_amount === '' ? null : (float) $transaction_amount;
        }

        return [
            'transaction_date'        => $transaction_date,
            'transaction_check'       => $transaction_check,
            'transaction_description' => $transaction_description,
            'transaction_amount'      => $transaction_amount,
        ];
    }
}