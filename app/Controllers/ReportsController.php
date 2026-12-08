<?php

namespace App\Controllers;

use Config\Database;
use DateTimeImmutable;

class ReportsController extends BaseController
{
    public function index()
    {
        $today = new DateTimeImmutable('today');
        $period = (string) $this->request->getGet('period');
        if ($period === 'custom') {
            $from = $this->validDate((string) $this->request->getGet('from')) ?? $today->modify('first day of this month');
            $to = $this->validDate((string) $this->request->getGet('to')) ?? $today;
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }
        } elseif ($period === '3' || $period === '6') {
            $from = $today->modify('first day of this month')->modify('-' . ((int) $period - 1) . ' months');
            $to = $today;
        } else {
            $period = 'month';
            $from = $today->modify('first day of this month');
            $to = $today;
        }

        $rows = Database::connect()->table('stock_movements')
            ->select('type, SUM(quantity) AS quantity, COUNT(*) AS activity_count')
            ->where('created_at >=', $from->format('Y-m-d 00:00:00'))
            ->where('created_at <=', $to->format('Y-m-d 23:59:59'))
            ->groupBy('type')->orderBy('type')->get()->getResultArray();

        $activities = [];
        foreach ($rows as $row) {
            $activities[] = [
                'type' => $row['type'],
                'label' => movement_label($row['type']),
                'quantity' => (int) $row['quantity'],
                'activity_count' => (int) $row['activity_count'],
            ];
        }
        $totalUnits = array_sum(array_column($activities, 'quantity'));
        $totalActivities = array_sum(array_column($activities, 'activity_count'));

        return $this->renderPage('Laporan aktivitas stok', 'reports/index', [
            'period' => $period,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'activities' => $activities,
            'totalUnits' => $totalUnits,
            'totalActivities' => $totalActivities,
        ]);
    }

    private function validDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $date : null;
    }
}
