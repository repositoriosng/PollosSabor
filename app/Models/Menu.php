<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'idmenu';
    public $timestamps = false;
    protected $fillable = ['nombre_menu', 'fecha', 'activo'];

    public function items()
    {
        return $this->hasMany(ListaMenu::class, 'idmenu', 'idmenu');
    }
}
