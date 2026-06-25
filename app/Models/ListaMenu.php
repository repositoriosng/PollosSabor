<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaMenu extends Model
{
    protected $table = 'lista_menu';
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = null;
    protected $fillable = ['idmenu', 'id_presentacion', 'stock_diario', 'precio_oferta'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu', 'idmenu');
    }

    public function presentacion()
    {
        return $this->belongsTo(Presentacion::class, 'id_presentacion', 'id_presentacion');
    }
}
