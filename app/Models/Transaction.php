<?php

declare(strict_types = 1);

namespace App\Models;

use App\Model;

class Transaction extends Model
{
    public function getTransactions()
    {
        $stmt = $this->db->query("SELECT * FROM transactions ORDER BY transaction_date DESC");

        return $stmt->fetchAll();
    }

    public function getTransactionsTotal(array $transactions): float
    {
        return array_sum(array_map(
            fn ($transaction) => (float) $transaction['transaction_amount'],
            $transactions
        ));
    }

    public function importCSV(string $filename): void
    {
        if (($file = fopen($filename, "r")) === false) {
            die("Unable to open uploaded CSV file.");
        }

        // Skip header row
        fgetcsv($file, 10000, ",");

        $sql = "
            INSERT INTO transactions 
                (transaction_check, transaction_description, transaction_amount, transaction_date) 
            VALUES 
                (:transaction_check, :transaction_description, :transaction_amount, :transaction_date)
        ";

        $stmt = $this->db->prepare($sql);

        while (($data = fgetcsv($file, 10000, ",")) !== false) {
            $transaction = $this->formatCSVRow($data);

            $stmt->execute([
                ':transaction_check'       => $transaction['transaction_check'],
                ':transaction_description' => $transaction['transaction_description'],
                ':transaction_amount'      => $transaction['transaction_amount'],
                ':transaction_date'        => $transaction['transaction_date'],
            ]);
        }

        fclose($file);
    }

    private function formatCSVRow(array $data): array
    {
        $transaction_date        = $data[0] ?? null;
        $transaction_check       = $data[1] ?? null;
        $transaction_description = $data[2] ?? null;
        $transaction_amount      = $data[3] ?? null;

        // Convert date from MM/DD/YYYY to YYYY-MM-DD
        if ($transaction_date !== null && trim($transaction_date) !== '') {
            $date = \DateTime::createFromFormat('m/d/Y', trim($transaction_date));
            $transaction_date = $date ? $date->format('Y-m-d') : null;
        }

        // Convert empty check number to NULL
        if ($transaction_check !== null) {
            $transaction_check = trim($transaction_check);
            $transaction_check = $transaction_check === '' ? null : (int) $transaction_check;
        }

        // Remove currency formatting from amount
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