<?php
namespace App\Repositories;
use App\Models\Magazin;
use App\Repositories\Interfaces\MagazinRepositoryInterface;
use Illuminate\Support\Facades\DB;
class MagazinRepository implements  MagazinRepositoryInterface {

    public function createmagazin(array $data): Magazin{
        // Ensure the 'id' field is set to the user's UUID
        if (!isset($data['id'])) {
            throw new \InvalidArgumentException('User ID is required to create a magazin.');
        }
        return Magazin::create($data);
    }

    public function getAllWithCategories()
{
    return Magazin::with('category')
        ->select([
            'id as uuid',
            'nom_enseigne',
            'siret',
            'adresse',
            'ville',
            'code_postal',
            'telephone',
            'email',
            'geom',
            'description',
            'logoUrl',
            'Categorieid',
        ])
        ->get();
}

    public function getById($id): ?Magazin{
        return Magazin::with('category')->find($id);
    }
    
    public function update(Magazin $magazin): bool{
        return $magazin->save();
    }

    public function delete($id): bool
{
    return DB::transaction(function () use ($id) {

        $magazin = $this->getById($id);

        if (!$magazin) {
            return false;
        }

        // Récupérer les identifiants des récompenses du magasin
        $rewardIds = DB::table('rewards')
            ->where('magasin_id', $id)
            ->pluck('id');

        // Supprimer les utilisations de ces récompenses
        DB::table('reward_claims')
            ->whereIn('reward_id', $rewardIds)
            ->delete();

        // Supprimer les récompenses du magasin
        DB::table('rewards')
            ->where('magasin_id', $id)
            ->delete();

        // Supprimer les associations avec les clients
        DB::table('clientmagasin')
            ->where('magasin_id', $id)
            ->delete();

        // Supprimer le magasin
        return $magazin->delete();
    });
}

}

?>