<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jogo;

class JogoController extends Controller
{
    public function index()
    {
        return Jogo::all();
    }

    public function store(Request $request)
    {
        $jogo = Jogo::create($request->all());
        return response()->json($jogo, 201);
    }

    public function show(string $id)
    {
        return Jogo::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $jogo = Jogo::findOrFail($id);
        $jogo->update($request->all());
        return response()->json($jogo, 200);
    }

    public function destroy(string $id)
    {
        Jogo::destroy($id);
        return response()->json(null, 204);
    }
}
