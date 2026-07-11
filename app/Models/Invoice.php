<?php

declare(strict_types = 1);

namespace App\Models;

use App\Model;
use PDO;

class Invoice extends Model
{
    public function all(int $status): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, invoice_number, amount, status
             FROM invoices
             WHERE status = ?'
        );

        $stmt->execute([$status]);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}