<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = ['cliente_id','total','fecha','estatus'];

     //un Pedido pertenece a un Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    //un Pedido tiene muchos PedidoDetalle
    public function pedidodetalles()
    {
        return $this->hasMany(PedidoDetalle::class);
    }
    // recalcula el total del pedido
    public function recalcularTotal(): void
    {
        $this->total = $this->pedidodetalles()->sum('subtotal');
        // evita disparar eventos en cascada
        $this->saveQuietly();
    }

   
}
