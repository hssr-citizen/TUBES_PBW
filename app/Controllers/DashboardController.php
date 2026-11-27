<?php

namespace App\Controllers;

use Config\Database;
use DateTimeImmutable;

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
            'adjustments' => $db->table('adjustment_requests')->where('status', 'pending')->countAllResults(),
        ];
        $lowStockItems = $db->table('products')->select('id, code, name, stock, minimum_stock')->where('is_active', 1)->where('stock <= minimum_stock', null, false)->orderBy('stock', 'ASC')->limit(5)->get()->getResultArray();
        $recent = $db->table('stock_movements m')->select('m.*, p.code, p.name AS product_name, u.name AS user_name')->join('products p', 'p.id = m.product_id')->join('users u', 'u.id = m.created_by')->orderBy('m.created_at', 'DESC')->limit(7)->get()->getResultArray();

        $managerView = in_array(session()->get('role'), ['manager', 'owner'], true);
        $salesStats = null;
        $chartData = null;
        if ($managerView) {
            $firstDay = date('Y-m-01');
            $currentSales = $db->table('sales')->selectSum('total', 'revenue')->selectSum('quantity', 'units')->where('sold_at >=', $firstDay)->where('sold_at <=', date('Y-m-d'))->get()->getRowArray();
            $topCategory = $db->table('sales s')->select('c.name, SUM(s.total) AS revenue')->join('products p', 'p.id = s.product_id')->join('categories c', 'c.id = p.category_id')->where('s.sold_at >=', $firstDay)->where('s.sold_at <=', date('Y-m-d'))->groupBy('c.id, c.name')->orderBy('revenue', 'DESC')->get()->getRowArray();
            $salesStats = ['revenue' => (float) ($currentSales['revenue'] ?? 0), 'units' => (int) ($currentSales['units'] ?? 0), 'top_category' => $topCategory['name'] ?? 'Belum ada'];

            $start = (new DateTimeImmutable('first day of this month'))->modify('-5 months');
            $monthValues = [];
            $cursor = $start;
            for ($i = 0; $i < 6; $i++) {
                $monthValues[$cursor->format('Y-m')] = 0.0;
                $cursor = $cursor->modify('+1 month');
            }
            $rows = $db->table('sales')->select("DATE_FORMAT(sold_at, '%Y-%m') AS month_key", false)->selectSum('total', 'revenue')->where('sold_at >=', $start->format('Y-m-d'))->where('sold_at <=', date('Y-m-d'))->groupBy('month_key')->orderBy('month_key')->get()->getResultArray();
            foreach ($rows as $row) {
                if (isset($monthValues[$row['month_key']])) {
                    $monthValues[$row['month_key']] = (float) $row['revenue'];
                }
            }
            $hasEnough = count(array_filter($monthValues, static fn ($value) => $value > 0)) >= 3;
            $average = $hasEnough ? array_sum(array_slice(array_values($monthValues), -3)) / 3 : null;
            $labels = array_keys($monthValues);
            $actual = array_values($monthValues);
            $forecast = array_fill(0, count($labels), null);
            if ($hasEnough) {
                $forecast[count($labels) - 1] = $actual[count($actual) - 1];
                $endMonth = new DateTimeImmutable('first day of this month');
                for ($step = 1; $step <= 3; $step++) {
                    $labels[] = $endMonth->modify('+' . $step . ' month')->format('Y-m');
                    $actual[] = null;
                    $forecast[] = round($average, 2);
                }
            }
            $chartData = ['labels' => $labels, 'actual' => $actual, 'forecast' => $forecast, 'forecastAvailable' => $hasEnough];
        }

        return $this->renderPage('Ringkasan gudang', 'dashboard/index', compact('stats', 'lowStockItems', 'recent', 'managerView', 'salesStats', 'chartData'));
    }
}
