<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
{
    $query = Pet::query();

    if ($request->has('buscar')) {
        $query->where('especie', 'LIKE', '%' . $request->buscar . '%');
        //           ↑ cambiamos 'species' por 'especie' porque tu BD usa español
    }

    $pets = $query->latest()->paginate(5)->appends($request->query());

    return view('pets.index', compact('pets'));
}

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'especie' => 'required|string|max:255',
            'edad' => 'required|integer|min:0',
        ]);

        Pet::create([
            'nombre' => $request->nombre,
            'especie' => $request->especie,
            'edad' => $request->edad,
        ]);

        return redirect()->route('pets.index')->with('success', 'Mascota registrada correctamente.');
    }
}
