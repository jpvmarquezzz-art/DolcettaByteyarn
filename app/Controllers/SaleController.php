<?php

namespace App\Controllers;

use App\Models\SaleModel;

class SaleController extends BaseController
{
    public function index(): string
    {
        $search   = trim((string) $this->request->getGet('q'));
        $dateFrom = $this->sanitizeDate($this->request->getGet('date_from'));
        $dateTo   = $this->sanitizeDate($this->request->getGet('date_to'));

        $saleModel = new SaleModel();
        $sales     = $saleModel->buildHistoryQuery($search, $dateFrom, $dateTo)->paginate(15, 'sales');

        return view('staff/sales/index', [
            'pageTitle' => 'Sales History',
            'activeNav' => 'sales',
            'staff'     => $this->currentStaff(),
            'sales'     => $sales,
            'pager'     => $saleModel->pager,
            'search'    => $search,
            'dateFrom'  => $dateFrom,
            'dateTo'    => $dateTo,
        ]);
    }

    private function sanitizeDate(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $trimmed = trim($input);
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return null;
        }

        $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $trimmed);
        if ($dt === false || $dt->format('Y-m-d') !== $trimmed) {
            return null;
        }

        return $trimmed;
    }
}
