<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientMagasin extends Model {
    use HasFactory;
 protected $table = 'clientmagasin';
    protected $fillable =[
        'id',
        'client_id',
        'created_at',
        'magasin_id' ,
        'cumulpoint',
        'solde'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>