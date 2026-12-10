@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Here\'s what\'s happening today')

@section('content')

{{-- ── RANGÉE 1 : Stats principales ──────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $totalEmployees }}</div>
            <div class="stat-label">Total Employees</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon pink"><i class="fas fa-user-tie"></i></div>
            <div class="stat-value">{{ $totalClients }}</div>
            <div class="stat-label">Total Clients</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
            <div class="stat-value">{{ $totalSales }}</div>
            <div class="stat-label">Total Sales</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-value">{{ number_format($totalRevenue, 0) }}</div>
            <div class="stat-label">Total Revenue (MAD)</div>
        </div>
    </div>
</div>

{{-- ── RANGÉE 2 : Stats CRM ───────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c)">
                <i class="fas fa-user-clock"></i>
            </div>
            <div class="stat-value">{{ $totalProspects }}</div>
            <div class="stat-label">Total Prospects</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-value">{{ $totalOpportunites }}</div>
            <div class="stat-label">Opportunités</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7)">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-value">{{ $totalTaches }}</div>
            <div class="stat-label">Tâches en cours</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#fa709a,#fee140)">
                <i class="fas fa-users-cog"></i>
            </div>
            <div class="stat-value">{{ $totalEquipes }}</div>
            <div class="stat-label">Équipes de vente</div>
        </div>
    </div>
</div>

{{-- ── RANGÉE 3 : Graphique ventes ──────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="crm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                        <i class="fas fa-chart-bar me-2" style="color:#6c63ff"></i>Sales — Last 7 Days
                    </h6>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">Revenue trend this week</div>
                </div>
                <a href="{{ route('admin.sales.index') }}" class="btn-crm-edit" style="font-size:12px">
                    View All →
                </a>
            </div>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="crm-card" style="height:100%">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">
                <i class="fas fa-chart-pie me-2" style="color:#43e97b"></i>Sales Status
            </h6>
            <canvas id="statusChart" height="180"></canvas>
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px">
                <div style="display:flex;justify-content:space-between;font-size:13px">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#43e97b;margin-right:6px"></span>Completed</span>
                    <span style="font-weight:600">{{ $completedSales ?? 0 }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ffc107;margin-right:6px"></span>Pending</span>
                    <span style="font-weight:600">{{ $pendingSales ?? 0 }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ff6584;margin-right:6px"></span>Cancelled</span>
                    <span style="font-weight:600">{{ $cancelledSales ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── RANGÉE 3 : Ventes récentes + Prospects récents ────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="crm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                    <i class="fas fa-shopping-cart me-2 text-primary"></i>Recent Sales
                </h6>
                <a href="{{ route('admin.sales.index') }}" class="btn-crm-primary" style="font-size:12px;padding:6px 12px">View All</a>
            </div>
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Employee</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                    <tr>
                        <td>{{ $sale->client->user->name ?? 'N/A' }}</td>
                        <td>{{ $sale->employee->name ?? 'N/A' }}</td>
                        <td>{{ number_format($sale->total, 2) }} MAD</td>
                        <td><span class="badge-{{ $sale->status }}">{{ ucfirst($sale->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="color:var(--text-muted);text-align:center;padding:20px">No sales yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="crm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                    <i class="fas fa-user-clock me-2" style="color:#f5576c"></i>Prospects Récents
                </h6>
                <a href="{{ route('admin.prospects.index') }}" class="btn-crm-primary" style="font-size:12px;padding:6px 12px">View All</a>
            </div>
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Source</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProspects as $prospect)
                    <tr>
                        <td>{{ $prospect->prenom }} {{ $prospect->nom }}</td>
                        <td style="color:var(--text-muted);font-size:12px">{{ $prospect->email ?? '—' }}</td>
                        <td>{{ $prospect->source ?? '—' }}</td>
                        <td>
                            <span class="badge-{{ $prospect->statut === 'converti' ? 'completed' : ($prospect->statut === 'perdu' ? 'cancelled' : 'pending') }}">
                                {{ ucfirst($prospect->statut) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="color:var(--text-muted);text-align:center;padding:20px">No prospects yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── RANGÉE 4 : Clients récents + Journal d'activité ───────────────── --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="crm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                    <i class="fas fa-user-tie me-2" style="color:#a855f7"></i>Recent Clients
                </h6>
                <a href="{{ route('admin.clients.index') }}" class="btn-crm-primary" style="font-size:12px;padding:6px 12px">View All</a>
            </div>
            <table class="crm-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentClients as $client)
                    <tr>
                        <td>{{ $client->user->name ?? 'N/A' }}</td>
                        <td style="color:var(--text-muted);font-size:12px">{{ $client->user->email ?? 'N/A' }}</td>
                        <td>{{ $client->company ?? '—' }}</td>
                        <td><span class="badge-{{ $client->user->status ?? 'active' }}">{{ ucfirst($client->user->status ?? 'active') }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="color:var(--text-muted);text-align:center;padding:20px">No clients yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="crm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">
                    <i class="fas fa-history me-2" style="color:#38f9d7"></i>Journal d'Activité
                </h6>
                <a href="{{ route('admin.journal.index') }}" class="btn-crm-primary" style="font-size:12px;padding:6px 12px">View All</a>
            </div>
            <div style="max-height:260px;overflow-y:auto">
                @forelse($recentActivities as $log)
                <div style="display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid var(--border-color)">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-bolt" style="color:white;font-size:12px"></i>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary)">
                            {{ $log->utilisateur->name ?? 'Système' }}
                        </div>
                        <div style="font-size:12px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ $log->action }}
                            @if($log->objet_type)
                                — <span style="color:var(--primary)">{{ class_basename($log->objet_type) }}</span>
                            @endif
                        </div>
                    </div>
                    <div style="font-size:11px;color:var(--text-muted);flex-shrink:0">
                        {{ $log->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div style="color:var(--text-muted);text-align:center;padding:20px">
                    <i class="fas fa-history" style="font-size:24px;margin-bottom:8px;display:block;opacity:0.3"></i>
                    No activity yet
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Sales line chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'bar',
    data: {
        labels: @json($salesChart->pluck('date')),
        datasets: [{
            label: 'Revenue (MAD)',
            data: @json($salesChart->pluck('total')),
            backgroundColor: 'rgba(108,99,255,0.3)',
            borderColor: '#6c63ff',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }, {
            label: 'Number of Sales',
            data: @json($salesChart->pluck('count')),
            type: 'line',
            borderColor: '#43e97b',
            backgroundColor: 'rgba(67,233,123,0.1)',
            borderWidth: 2,
            pointBackgroundColor: '#43e97b',
            pointRadius: 4,
            tension: 0.4,
            yAxisID: 'y1',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                labels: { color: '#6b6b80', font: { size: 12 } }
            }
        },
        scales: {
            x: {
                ticks: { color: '#6b6b80' },
                grid: { color: 'rgba(255,255,255,0.04)' }
            },
            y: {
                ticks: { color: '#6b6b80' },
                grid: { color: 'rgba(255,255,255,0.04)' }
            },
            y1: {
                position: 'right',
                ticks: { color: '#43e97b' },
                grid: { drawOnChartArea: false }
            }
        }
    }
});

// Status donut chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [{{ $completedSales ?? 0 }}, {{ $pendingSales ?? 0 }}, {{ $cancelledSales ?? 0 }}],
            backgroundColor: ['rgba(67,233,123,0.8)', 'rgba(255,193,7,0.8)', 'rgba(255,101,132,0.8)'],
            borderColor: ['#43e97b', '#ffc107', '#ff6584'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
@endpush

@endsection