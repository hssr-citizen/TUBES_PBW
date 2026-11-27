<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'name', 'category_id', 'brand', 'shoe_type', 'size', 'unit', 'minimum_stock', 'selling_price', 'location_id', 'description', 'is_active'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
