<?php

namespace App\Controllers;

use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $stats = [
            'products' => $db->table('products')->where('is_active', 1)->countAllResults(),
            'categories' => $db->table('categories')->where('is_active', 1)->countAllResults(),
            'stock' => (int) ($db->table('products')->selectSum('stock', 'total')->get()->getRowArray()['total'] ?? 0),
            'low_stock' => $db->table('products')->where('is_active', 1)->where('stock <= minimum_stock', null, false)->countAllResults(),
            'loans' => $db->table('loans')->where('status', 'borrowed')->countAllResults(),
            'adjustments' => $db->table('adjustment_requests')->where('status', 'pending')->countAllResults()
                + $db->table('stock_change_requests')->where('status', 'pending')->countAllResults(),
        ];
        $lowStockItems = $db->table('products')->select('id, code, name, stock, minimum_stock')->where('is_active', 1)->where('stock <= minimum_stock', null, false)->orderBy('stock', 'ASC')->limit(5)->get()->getResultArray();
        $recent = $db->table('stock_movements m')->select('m.*, p.code, p.name AS product_name, u.name AS user_name')->join('products p', 'p.id = m.product_id')->join('users u', 'u.id = m.created_by')->orderBy('m.created_at', 'DESC')->limit(7)->get()->getResultArray();

        $managerView = in_array(session()->get('role'), ['manager', 'owner'], true);
        $monthlyActivity = [];
        if ($managerView) {
            $monthlyActivity = $db->table('stock_movements')->select('type, SUM(quantity) AS quantity')
                ->where('created_at >=', date('Y-m-01 00:00:00'))->where('created_at <=', date('Y-m-d 23:59:59'))
                ->groupBy('type')->orderBy('type')->get()->getResultArray();
        }

        return $this->renderPage('Ringkasan gudang', 'dashboard/index', compact('stats', 'lowStockItems', 'recent', 'managerView', 'monthlyActivity'));
    }
}
