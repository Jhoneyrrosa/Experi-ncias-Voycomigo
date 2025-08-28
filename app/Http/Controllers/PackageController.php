<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    // Lista (GET /pacotes)
    public function index()
    {
        $packages = Package::all();
        return view('pacotes', compact('packages'));
    }

    // Formulário (GET /pacotes/novo)
    public function create()
    {
        return view('packages.create');
    }

    // Salvar (POST /pacotes)
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'destination' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'days'        => 'required|integer|min:1',
            'image_url'   => 'nullable|url',
        ]);

        Package::create($data);

        // redireciona para a LISTA (GET /pacotes)
        return redirect()->route('packages.index')->with('ok', 'Pacote criado com sucesso!');
    }
}
