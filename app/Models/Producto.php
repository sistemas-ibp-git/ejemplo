<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    Protected $fillable = ['nombre','precio','foto','estatus'];
    
    //un Producto aparece en muchos PedidoDetalle
    public function pedidodetalle()
    {
        return $this->hasMany(PedidoDetalle::class);
    }
   
}


