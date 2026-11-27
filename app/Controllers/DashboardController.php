<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SaleModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        [$todayStart, $todayEnd, $todayDate] = manila_today_bounds();

        $saleModel    = new SaleModel();
        $productModel = new ProductModel();

        $metrics = $saleModel->getMetricsForRange($todayStart, $todayEnd);

        return view('staff/dashboard', [
            'pageTitle'       => 'Dashboard',
            'activeNav'       => 'dashboard',
            'staff'           => $this->currentStaff(),
            'todayDate'       => $todayDate,
            'metrics'         => $metrics,
            'lowStockCount'   => $productModel->countLowStock(),
            'outOfStockCount' => $productModel->countOutOfStock(),
            'recentSales'     => $saleModel->getRecentSales(6),
        ]);
    }
}
