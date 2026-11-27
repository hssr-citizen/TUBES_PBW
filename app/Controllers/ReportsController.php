<?php

namespace App\Controllers;

use Config\Database;
use DateTimeImmutable;

class ReportsController extends BaseController
{
    public function index()
    {
        $period = (string) $this->request->getGet('period');
        $today = new DateTimeImmutable('today');
        if ($period === 'custom') {
            $fromInput = (string) $this->request->getGet('from');
            $toInput = (string) $this->request->getGet('to');
            $from = DateTimeImmutable::createFromFormat('!Y-m-d', $fromInput) ?: $today->modify('first day of this month');
            $to = DateTimeImmutable::createFromFormat('!Y-m-d', $toInput) ?: $today;
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }
        } elseif ($period === '3') {
            $from = $today->modify('first day of this month')->modify('-2 months');
            $to = $today;
        } elseif ($period === '6') {
            $from = $today->modify('first day of this month')->modify('-5 months');
            $to = $today;
        } else {
            $period = 'month';
            $from = $today->modify('first day of this month');
            $to = $today;
        }

        $months = [];
        $cursor = $from->modify('first day of this month');
        $lastMonth = $to->modify('first day of this month');
        while ($cursor <= $lastMonth && count($months) < 60) {
            $months[$cursor->format('Y-m')] = ['revenue' => 0.0, 'units' => 0];
            $cursor = $cursor->modify('+1 month');
        }

        $db = Database::connect();
        $monthlyRows = $db->table('sales')
            ->select("DATE_FORMAT(sold_at, '%Y-%m') AS month_key", false)
            ->selectSum('total', 'revenue')->selectSum('quantity', 'units')
            ->where('sold_at >=', $from->format('Y-m-d'))->where('sold_at <=', $to->format('Y-m-d'))
            ->groupBy('month_key')->orderBy('month_key')->get()->getResultArray();
        foreach ($monthlyRows as $row) {
            if (isset($months[$row['month_key']])) {
                $months[$row['month_key']] = ['revenue' => (float) $row['revenue'], 'units' => (int) $row['units']];
            }
        }

        $categories = $db->table('sales s')->select('c.name, SUM(s.total) AS revenue, SUM(s.quantity) AS units')
            ->join('products p', 'p.id = s.product_id')->join('categories c', 'c.id = p.category_id')
            ->where('s.sold_at >=', $from->format('Y-m-d'))->where('s.sold_at <=', $to->format('Y-m-d'))
            ->groupBy('c.id, c.name')->orderBy('revenue', 'DESC')->get()->getResultArray();
        $topProducts = $db->table('sales s')->select('p.name, p.code, SUM(s.quantity) AS units, SUM(s.total) AS revenue')
            ->join('products p', 'p.id = s.product_id')->where('s.sold_at >=', $from->format('Y-m-d'))->where('s.sold_at <=', $to->format('Y-m-d'))
            ->groupBy('p.id, p.name, p.code')->orderBy('units', 'DESC')->limit(5)->get()->getResultArray();

        $totalRevenue = array_sum(array_column($months, 'revenue'));
        $totalUnits = array_sum(array_column($months, 'units'));
        $forecastMonths = $months;
        if (count($forecastMonths) < 3) {
            $forecastMonths = [];
            $forecastStart = $lastMonth->modify('-3 months');
            $forecastEnd = $lastMonth->modify('-1 day');
            $sourceCursor = $forecastStart;
            while ($sourceCursor < $lastMonth) {
                $forecastMonths[$sourceCursor->format('Y-m')] = ['revenue' => 0.0, 'units' => 0];
                $sourceCursor = $sourceCursor->modify('+1 month');
            }
            $forecastRows = $db->table('sales')->select("DATE_FORMAT(sold_at, '%Y-%m') AS month_key", false)->selectSum('total', 'revenue')
                ->where('sold_at >=', $forecastStart->format('Y-m-d'))->where('sold_at <=', $forecastEnd->format('Y-m-d'))
                ->groupBy('month_key')->orderBy('month_key')->get()->getResultArray();
            foreach ($forecastRows as $row) {
                if (isset($forecastMonths[$row['month_key']])) {
                    $forecastMonths[$row['month_key']]['revenue'] = (float) $row['revenue'];
                }
            }
        }
        $monthsWithSales = count(array_filter($forecastMonths, static fn ($row) => $row['revenue'] > 0));
        $forecastAvailable = count($forecastMonths) >= 3 && $monthsWithSales >= 3;
        $forecast = null;
        if ($forecastAvailable) {
            $lastThree = array_slice(array_column($forecastMonths, 'revenue'), -3);
            $forecast = array_sum($lastThree) / 3;
        }

        $lineLabels = array_keys($months);
        $actualLine = array_map(static fn ($row) => $row['revenue'], array_values($months));
        $forecastLine = array_fill(0, count($lineLabels), null);
        if ($forecastAvailable) {
            $lastActual = (float) end($actualLine);
            $baseMonth = $lastMonth;
            for ($step = 1; $step <= 3; $step++) {
                $futureMonth = $baseMonth->modify('+' . $step . ' month')->format('Y-m');
                $lineLabels[] = $futureMonth;
                $actualLine[] = null;
                $forecastLine[] = round($forecast, 2);
            }
            if (count($forecastLine) > 0) {
                $forecastLine[count($months) - 1] = round($lastActual, 2);
            }
        }

        $chartData = [
            'line' => ['labels' => $lineLabels, 'actual' => $actualLine, 'forecast' => $forecastLine],
            'donut' => ['labels' => array_column($categories, 'name'), 'values' => array_map('floatval', array_column($categories, 'revenue'))],
            'bar' => ['labels' => array_column($topProducts, 'name'), 'values' => array_map('intval', array_column($topProducts, 'units'))],
        ];
        $periodLabel = $from->format('d/m/Y') . ' – ' . $to->format('d/m/Y');

        return $this->renderPage('Laporan penjualan dan forecast', 'reports/index', [
            'period' => $period,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'periodLabel' => $periodLabel,
            'months' => $months,
            'categories' => $categories,
            'topProducts' => $topProducts,
            'totalRevenue' => $totalRevenue,
            'totalUnits' => $totalUnits,
            'forecast' => $forecast,
            'forecastAvailable' => $forecastAvailable,
            'chartData' => $chartData,
            'updatedAt' => date('d/m/Y H:i'),
        ]);
    }
}
