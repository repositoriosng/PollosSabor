<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPresentacion extends Model
{
    protected $table = 'tipo_presentacion';
    protected $primaryKey = 'id_tipo';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}
