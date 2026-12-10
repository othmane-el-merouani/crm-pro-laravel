<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\ClientService;
use App\Http\Requests\Admin\StoreClientRequest;
use App\Http\Requests\Admin\UpdateClientRequest;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(private ClientService $clientService)
    {
    }

    public function index(Request $request)
    {
        $query = Client::with(['user', 'adresse'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('company', 'like', "%{$search}%");
        }

        $clients = $query->paginate(15)->withQueryString();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $this->clientService->createClient($request->validated());

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client created successfully!');
    }

    public function edit(Client $client)
    {
        $client->load(['user', 'adresse']);
        return view('admin.clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->clientService->updateClient($client, $request->validated());

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client)
    {
        $this->clientService->deleteClient($client);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client deleted successfully!');
    }

    public function export()
    {
        $clients = Client::with(['user', 'adresse'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Company', 'City', 'Country', 'Status', 'Created']);

            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->id,
                    $client->user->name ?? '',
                    $client->user->email ?? '',
                    $client->user->phone ?? '',
                    $client->company ?? '',
                    $client->adresse->ville ?? '',
                    $client->adresse->pays ?? '',
                    $client->user->status ?? '',
                    $client->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
