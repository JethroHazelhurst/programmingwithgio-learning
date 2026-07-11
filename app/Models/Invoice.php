<?php

declare(strict_types = 1);

namespace App\Models;

use App\Model;
use PDO;

class Invoice extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM invoices'
        );

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}