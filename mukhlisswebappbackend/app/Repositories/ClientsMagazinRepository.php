<?php
namespace App\Repositories;
use App\Repositories\Interfaces\ClientsMagazinRepositoryInterface;
use App\Models\ClientMagasin;

class ClientsMagazinRepository implements ClientsMagazinRepositoryInterface {
    public function getClientsByMagazinId($magazinId) {
        return ClientMagasin:: with('client')
            ->where('magasin_id', $magazinId)
            ->get()
            ->map(fn ($cm) => [
                'id'         => $cm->client_id,
                'nom'        => $cm->client?->name, // ou ->nom selon votre table
                'prenom'     => $cm->client?->prenom,
                'email'      => $cm->client?->email,
                'telephone'  => $cm->client?->telephone,
                'cumulpoint' => $cm->cumulpoint,
                'solde'      => $cm->solde,
                'created_at' => $cm->created_at,
            ]);
    }
}













?>