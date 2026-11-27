<?php

namespace App\Models;

use CodeIgniter\Model;

class LoanModel extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'borrower', 'borrowed_at', 'due_at', 'quantity', 'status', 'returned_at', 'created_by', 'note'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
