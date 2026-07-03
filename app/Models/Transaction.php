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

    public function create(array $transaction): void
    {
        $sql = "INSERT INTO transactions 
            (transaction_check, transaction_description, transaction_amount, transaction_date) 
        VALUES 
            (:transaction_check, :transaction_description, :transaction_amount, :transaction_date)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':transaction_check'       => $transaction['transaction_check'],
            ':transaction_description' => $transaction['transaction_description'],
            ':transaction_amount'      => $transaction['transaction_amount'],
            ':transaction_date'        => $transaction['transaction_date'],
        ]);
    }
}