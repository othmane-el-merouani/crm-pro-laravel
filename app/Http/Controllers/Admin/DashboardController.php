<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\Sale;
use App\Models\Invoice;
use App\Models\Prospect;
use App\Models\Opportunite;
use App\Models\TacheCRM;
use App\Models\EquipeVente;
use App\Models\Notification;
use App\Models\JournalActivite;

class DashboardController extends Controller
{
    public function index()
    {
        // Rangée 1 — stats principales
        $totalEmployees = User::whereHas('roles', fn($q) => $q->where('name', 'employee'))->count();
        $totalClients   = Client::count();
        $totalSales     = Sale::count();
        $totalRevenue   = Sale::where('status', 'completed')->sum('total');

        // Rangée 2 — stats CRM
        $totalProspects    = Prospect::count();
        $totalOpportunites = Opportunite::count();
        $totalTaches       = TacheCRM::where('statut', '!=', 'terminee')->count();
        $totalEquipes      = EquipeVente::count();

        // Tableaux récents
        $recentSales     = Sale::with(['client.user', 'employee'])->latest()->take(5)->get();
        $recentClients   = Client::with('user')->latest()->take(5)->get();
        $recentProspects = Prospect::latest()->take(5)->get();

        // Activité récente (journal)
        $recentActivities = JournalActivite::with('utilisateur')->latest()->take(8)->get();

        // Notifications non lues
        $unreadNotifications = Notification::where('utilisateur_id', session('user_id'))
            ->whereNull('lu_at')->count();

        // Graphique — ventes des 7 derniers jours
        $salesChart = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'  => $date->format('M d'),
                'total' => Sale::whereDate('created_at', $date)->sum('total'),
                'count' => Sale::whereDate('created_at', $date)->count(),
            ];
        });

        // Stats donut
        $completedSales = Sale::where('status', 'completed')->count();
        $pendingSales   = Sale::where('status', 'pending')->count();
        $cancelledSales = Sale::where('status', 'cancelled')->count();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalClients',
            'totalSales',
            'totalRevenue',
            'totalProspects',
            'totalOpportunites',
            'totalTaches',
            'totalEquipes',
            'recentSales',
            'recentClients',
            'recentProspects',
            'recentActivities',
            'unreadNotifications',
            'salesChart',
            'completedSales',
            'pendingSales',
            'cancelledSales'
        ));
    }
}
