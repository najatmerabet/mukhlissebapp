<?php
namespace App\Services;
use App\Repositories\Interfaces\ClientsMagazinRepositoryInterface;
class ClientMagasinService {
    protected $clientsMagazinRepository;

    public function __construct(ClientsMagazinRepositoryInterface $clientsMagazinRepository) {
        $this->clientsMagazinRepository = $clientsMagazinRepository;
    }

    public function getClientsByMagazinId($magazinId) {
        return $this->clientsMagazinRepository->getClientsByMagazinId($magazinId);
    }
}




?>