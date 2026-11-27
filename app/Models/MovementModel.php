<?php

namespace App\Models;

use CodeIgniter\Model;

class MovementModel extends Model
{
    protected $table = 'stock_movements';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'type', 'quantity', 'stock_delta', 'stock_before', 'stock_after', 'source_location', 'destination_location', 'reference_type', 'reference_id', 'note', 'created_by', 'created_at'];
    protected $useTimestamps = false;
}
