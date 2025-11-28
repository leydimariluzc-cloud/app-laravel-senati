<?php

namespace App\Http\Controllers;

use App\Models\categoria;
use Database\Seeders\CategoriaSeeders;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;


class CategoriaController extends Controller

{

    public function listarCategorias()

    {

        $categorias = categoria::all();

        //$categorias = categoria::orderBy('created_at', 'asc')->get();

        return response()->json(

            [
                'Success' => true,
                'nombre' => str("leydi"),
                'holi' => $categorias
            ]

        );
    }
    public function guardarCategoria(Request $request)
    {

        $validate = $request->validate(
            [
                'descripcion' => 'required|string',
                'nombre' => 'required|string'
            ]

        );

        $categoria = categoria::create($request->all());
        return response()->json(
            [

                'Success' => true,
                'nombre' => 'leydi Contreras',
                'data' => $categoria
            ]

        );
    }
    public function editarCategoriaForm($id) {

    }

    public function eliminarCategoria($id_categoria) {
        $categoria = categoria::findOrFail($id_categoria);
        $categoria->delete();

        return response()->json([
                'Success' => true,
                'mensaje' => 'leydi contreras',
                'data' => '$categoria'
            ]
        );

    }
}; 
