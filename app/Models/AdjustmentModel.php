<?php

namespace App\Models;

use CodeIgniter\Model;

class AdjustmentModel extends Model
{
    protected $table = 'adjustment_requests';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'stock_before', 'physical_stock', 'difference', 'reason', 'status', 'submitted_by', 'reviewed_by', 'reviewed_at', 'review_note'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
