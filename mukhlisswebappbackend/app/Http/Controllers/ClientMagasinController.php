<?php
namespace App\Http\Controllers;
use  App\Services\ClientMagasinService;
use Illuminate\Http\Request;
use App\Models\ClientMagasin;
use Illuminate\Support\Facades\DB;
class ClientMagasinController extends Controller
{
    protected $clientMagasinService;

    public function __construct(ClientMagasinService $clientMagasinService)
    {
        $this->clientMagasinService = $clientMagasinService;
    }

    public function getClientsByMagazinId($magazinId)
    {
        $clients = $this->clientMagasinService->getClientsByMagazinId($magazinId);
        return response()->json($clients);
    }

    public function getHistorique($magasinId, $clientId)
    {
        $historique = DB::table('historique_solde')
            ->where('magasin_id', $magasinId)
            ->where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'cumulpoint', 'solde', 'created_at']);
        return response()->json($historique);
    }
}






?>