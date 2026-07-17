<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategoria extends Model
{
    use HasFactory;

    protected $table = 'subcategoria';
    protected $primaryKey = 'idsubcategoria';
    
    protected $fillable = [
        'nombre',
        'idcategoria',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'idcategoria', 'idcategoria');
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'idsubcategoria', 'idsubcategoria');
    }
}
