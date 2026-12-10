<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with('user')->latest()->get();
        return view('employee.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('employee.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users',
            'password'    => 'required|min:6',
            'phone'       => 'nullable|string|max:20',
            'company'     => 'nullable|string|max:255',
            'ville'       => 'nullable|string|max:255',
            'rue'         => 'nullable|string|max:255',
            'pays'        => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'status'   => 'active',
        ]);

        $clientRole = Role::where('name', 'client')->first();
        $user->addRole($clientRole);

        // Créer l'adresse si au moins un champ est rempli
        $adresseId = null;
        if ($request->filled('ville') || $request->filled('rue') || $request->filled('pays')) {
            $adresse = \App\Models\Adresse::create([
                'ville'       => $request->ville,
                'rue'         => $request->rue,
                'pays'        => $request->pays ?? 'Maroc',
                'code_postal' => $request->code_postal,
            ]);
            $adresseId = $adresse->id;
        }

        Client::create([
            'user_id'    => $user->id,
            'company'    => $request->company,
            'adresse_id' => $adresseId,
        ]);

        return redirect()->route('employee.clients.index')
            ->with('success', 'Client added successfully!');
    }


    public function edit(Client $client)
    {
        return view('employee.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $client->user_id,
            'phone'       => 'nullable|string|max:20',
            'company'     => 'nullable|string|max:255',
            'city'        => 'nullable|string|max:255',
            'rue'         => 'nullable|string|max:255',
            'pays'        => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:20',
        ]);

        // Update user
        $client->user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // Update or create adresse
        if ($client->adresse) {
            $client->adresse->update([
                'ville'       => $request->city,
                'rue'         => $request->rue,
                'pays'        => $request->pays,
                'code_postal' => $request->code_postal,
            ]);
        } else {
            $adresse = \App\Models\Adresse::create([
                'ville'       => $request->city,
                'rue'         => $request->rue,
                'pays'        => $request->pays ?? 'Maroc',
                'code_postal' => $request->code_postal,
            ]);
            $client->update(['adresse_id' => $adresse->id]);
        }

        // Update client
        $client->update(['company' => $request->company]);

        return redirect()->route('employee.clients.index')
            ->with('success', 'Client updated successfully!');
    }
}
