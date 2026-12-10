<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use App\Models\Client;
use App\Models\Adresse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ClientService
{
    /**
     * Create a new Client along with User and Address.
     *
     * @param array $data
     * @return Client
     */
    public function createClient(array $data): Client
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'phone'    => $data['phone'] ?? null,
                'status'   => 'active',
            ]);

            $clientRole = Role::where('name', 'client')->first();
            if ($clientRole) {
                $user->addRole($clientRole);
            }

            $adresse = null;
            if (!empty($data['ville'])) {
                $adresse = Adresse::create([
                    'pays'        => $data['pays'] ?? 'Maroc',
                    'ville'       => $data['ville'],
                    'quartier'    => $data['quartier'] ?? null,
                    'rue'         => $data['rue'] ?? null,
                    'code_postal' => $data['code_postal'] ?? null,
                ]);
            }

            return Client::create([
                'user_id'    => $user->id,
                'company'    => $data['company'] ?? null,
                'adresse_id' => $adresse?->id,
                'notes'      => $data['notes'] ?? null,
            ]);
        });
    }

    /**
     * Update an existing Client, its User, and its Address.
     *
     * @param Client $client
     * @param array $data
     * @return Client
     */
    public function updateClient(Client $client, array $data): Client
    {
        return DB::transaction(function () use ($client, $data) {
            $client->user->update([
                'name'  => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ]);

            if (!empty($data['ville'])) {
                if ($client->adresse) {
                    $client->adresse->update([
                        'pays'        => $data['pays'] ?? 'Maroc',
                        'ville'       => $data['ville'],
                        'quartier'    => $data['quartier'] ?? null,
                        'rue'         => $data['rue'] ?? null,
                        'code_postal' => $data['code_postal'] ?? null,
                    ]);
                } else {
                    $adresse = Adresse::create([
                        'pays'        => $data['pays'] ?? 'Maroc',
                        'ville'       => $data['ville'],
                        'quartier'    => $data['quartier'] ?? null,
                        'rue'         => $data['rue'] ?? null,
                        'code_postal' => $data['code_postal'] ?? null,
                    ]);
                    $client->update(['adresse_id' => $adresse->id]);
                }
            }

            $client->update([
                'company' => $data['company'] ?? null,
                'notes'   => $data['notes'] ?? null,
            ]);

            return $client;
        });
    }

    /**
     * Delete a client and its associated user.
     *
     * @param Client $client
     * @return bool
     */
    public function deleteClient(Client $client): bool
    {
        return DB::transaction(function () use ($client) {
            $user = $client->user;
            $deleted = $client->delete();
            if ($user) {
                $user->delete();
            }
            return $deleted;
        });
    }
}
