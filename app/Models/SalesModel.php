<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'sold_at', 'quantity', 'unit_price', 'total', 'created_by', 'note', 'created_at'];
    protected $useTimestamps = false;
}
