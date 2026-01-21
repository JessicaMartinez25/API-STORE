<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;


class CategoriaProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $categoria)

    //implementar ordenamiento


    {
        $categoria = Categoria:: find($categoria);
        if($categoria == null)
            return response ()->json(['error' => 'categoria no encontarda'], 404);


        //filtrado de parametros
        $query = $categoria-> productos();
        if ($request-> has ('precio_min')){
            $query-> where('precio', '>=', $request -> input('precio_min'));
        }

        if ($request->has ('precio_max')){
            $query-> where ('precio', '<=', $request -> input('precio_max'));
        }
        $productos = $query-> get();

        if ($request -> has ('fields')){
            $fields = explode (',', $request->input('fields'));
            $productos = $productos -> map($fields);
            return $productos ->only($fields);
        }


        if ($request->has ('sort')){
        $sortFields = explode (',', $request -> input ('sort'));
            foreach (sortFields as $field) {
                if (str_ends_with($field, '_desc')){
                    $query->orderBy(str_replace('_desc', '', $field), 'desc');

                    }else {
                        $query-> order(str_replace('_asc', '',$field), 'asc');
                    }
                }
            } 
            //implementar paginacion 
            $perpage = $request -> has ('per_page', 10);
            $productos = $query->paginate(1);

            //productos = $query -> get ();

            if ($request-> has ('fields')){
            $fields = explode (',', $request -> input ('fields'));
            }

    

        //MakeHidden para ocultar ciertos atributos. 

        return response()->json($categoria -> productos, 200);
        //
    }



    //filttrado, parametros






    public function store( $request, $categoria)
    {
        $categoria = Categoria :: find ($categoria);
        if ($categoria == null){
            return response()->json(['error' => 'categoria no encontrada', 404]);
        }

        try{
        $validateData = $request -> validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
        ]); 

    } catch(ValidationException $e){ 
        return response()->json(['error' => $e-> getMessage(), 400]);

    }


        $producto = new Producto($validateData);
        $producto-> categoria_id = $categoria->id;
        $producto-> save();
        return response ()-> json($producto, 201);


        //
    }

    //SHOW


    public function show(Request $request, $categoria, $producto )
    {

        $categoria = categoria:: find ($categoria);
        if ($categoria == null){
            return response ()-> json(['error' =>
            'categoria no encontrada', 400]);
        }


        $producto = Producto:: find($producto);
        if (!$producto || $producto-> categoria_id != $categoria->id){
            return response () -> json(['error' => 'El producto no pertenenece a la categoria o no existe '], 404);
        }


        if ($request -> has ('fields')){
            $fields = explode (',', $request->input('fields'));
            $producto =$producto ->only($fields);
        }

        return response ()-> json($producto, 200);
        //
    }






        //UPDATE

    public function update($categoria, Request $request, $producto)
    {



        $validateData = $request -> validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255',
        ]); 

        //
    }



    public function destroy(string $id)
    {
        //
    }
}
