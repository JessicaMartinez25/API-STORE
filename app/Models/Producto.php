<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;




class Producto extends Model
{
    protected $fillable = ['nombre','descripcion' ,'precio', 'categoria_id'];
    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }
    public function pedido(){
        return $this->belongsTo(Pedido::class,'detalle_pedido')
        ->withPiivot('cantidad','precio')->withTimestamps();
    }
    use HasFactory;

}
