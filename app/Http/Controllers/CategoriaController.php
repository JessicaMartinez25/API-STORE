<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {



        //Obtener todas las categorias y devolverlas en formato JSON
        $categorias = Categoria ::all();
        if ($request -> has ('fields')){
            $fields = explode (',', $request->input('fields'));
            $categorias = $categorias -> map (function ($categoria) use ($fields) {
            return $categoria ->only($fields);
        });

    }
        return response () -> json($categorias, 200);
    }



// agrega ordenamiento 





        //Crear una nueva categoria (POST / Categorias)
    public function store(Request $request)
    {
        // Validación de datos
        $validateData = $request -> validate([
            'nombre' => 'required|string|max:255',
            'descripción' => 'nullable|string'
        ]);


        // Crear una nueav categoria
        $categoria = categoria:: create($validateData);

        //Responder con la categoria creada

        return response()->json($categoria, 201);

    }



    // SHOW 
    
    public function show( Request $request, string $id)
    {
        $categoria = categoria :: find($id);

        // Verificar si la categoria existe
        if (!$categoria = null){
            return response()->json("Categoria no encontrada", 404);
        }
    
        if ($request -> has ('fields')){
            $fields = explode (',', $request->input('fields'));
            $categoria = $categoria -> only($fields);
        }
        return response ()-> json($categoria,200);
    }

        



        // Actualizar una categoria existente (PUT / categorias/{id})

    public function update(Request $request, $id)
    {

        // Buscar la categoria por ID
        $categoria = Categoria::find($id);

        // verificar si la categoria existe

        if (!$categoria) {
            return response() -> json(['error' => 'categoria no encontrada'], 404);
        }


          // Validación de los datos
        $validateData = $request -> validate([
            'nombre' => 'required1string|max:255',
            'descripcion' => 'nullable|string',
        ]); 
        //Devolver la categoria actualizada
        return response () -> json ($categoria, 200);

    }

        // Eliminar una categoria (DELETE/categorias/{id})
    public function destroy($id)
    {
        // Buscar la categoria por ID

    $categoria = Categoria:: find ($id);

        //Eliminar la categoria
    $categoria-> delete();

        //Devolver una respuesta exitosa
    return response()->json(['message' => 'categoria eliminada con éxito'],200);
    }
};

