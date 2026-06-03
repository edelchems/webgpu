<?php

namespace App\Http\Controllers\Operator; // <--- PERBAIKAN: Menambahkan 
use App\Http\Controllers\Controller;  // <--- PERBAIKAN: Wajib memanggil Controller dasar
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;


class DashboardOperatorController extends Controller
{
    /**
     * 1. DASHBOARD ADMIN (Bisa lihat semua metrik & keuangan)
     */
    public function index() {

    }
}
