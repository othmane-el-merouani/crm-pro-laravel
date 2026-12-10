<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Client;

class DashboardController extends Controller
{
    public function index()
    {
        $userId      = session('user_id');
        $mySales     = Sale::where('user_id', $userId)->count();
        $myRevenue   = Sale::where('user_id', $userId)->where('status', 'completed')->sum('total');
        $myClients   = Client::count();
        $recentSales = Sale::with(['client.user', 'invoice'])
            ->where('user_id', $userId)
            ->latest()->take(5)->get();

        return view('employee.dashboard', compact(
            'mySales',
            'myRevenue',
            'myClients',
            'recentSales'
        ));
    }
}
