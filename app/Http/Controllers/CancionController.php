<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cancion;
use App\Models\Cantante;


class CancionController extends Controller
{
    public function readOne($id) {
        
        $cancion = Cancion::find($id);
        if (!$cancion) {
            return response()->json(['message' => 'no se encontro'], 404);
        }
        return response()->json($cancion);
    }

    public function readAll() {
        $cancion = Cancion::all();
        return response()->json(Cantante::with('canciones')->findorfail($id));
    }

    public function create(Request $request) {

        $data = $request->validate([

            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantante_id' => 'required|exists:cantante,id',
        ]);

        $cancion = Cancion::create($data);
        return response()->json($cancion, 201);

    }
}
