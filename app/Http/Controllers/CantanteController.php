<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;


class CantanteController extends Controller
{
    public function readOne($id)
    {
        $cantante = Cantante::find($id);

        if (!$cantante) {
            return response()->json(['message' => 'Cantante not found'], 404);
        }

        return response()->json($cantante);
    }

    public function readAll()
    {
        return response()->json(Cantante::all());
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'nombre_artistico' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'activo' => 'required|boolean',
        ]);

        $cantante = Cantante::create($data);

        return response()->json($cantante, 201);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::find($id);

        if (!$cantante) {
            return response()->json(['message' => 'Cantante not found'], 404);
        }

        $data = $request->validate([
            'nombre_artistico' => 'sometimes|required|string|max:255',
            'fecha_nacimiento' => 'sometimes|required|date',
            'activo' => 'sometimes|required|boolean',
        ]);

        $cantante->update($data);

        return response()->json($cantante);
    }

    public function softdelete($id)
    {
        $cantante = Cantante::find($id);

        if (!$cantante) {
            return response()->json(['message' => 'Cantante not found'], 404);
        }

        $cantante->activo = false;
        $cantante->save();

        return response()->json(['message' => 'Cantante desactivado']);
    }
}
