<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    protected $fillable = ['usuario_id','total' , 'fecha_pedido'];
    public function usuario(){
        return $this->belongsTo(User::class);
    }
    public function producto(){
        return $this->belongsTo(Producto::class,'detalle_pedido')
        ->withPiivot('cantidad','precio')->withTimestamps();
    }
}
