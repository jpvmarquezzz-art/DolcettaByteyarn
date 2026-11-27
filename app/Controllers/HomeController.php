<?php

namespace App\Controllers;

use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();

        return view('public/home', [
            'pageTitle' => 'Dolcetta — Artisanal Gelateria',
            'products'  => $productModel->getPublicCatalog(),
            'isLoggedIn' => (bool) session()->get('is_logged_in'),
        ]);
    }
}
