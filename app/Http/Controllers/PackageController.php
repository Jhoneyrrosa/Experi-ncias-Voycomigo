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

        return redirect()->route('packages.index')->with('ok', 'Pacote criado com sucesso!');
    }

    // Formulário de edição (GET /pacotes/{package}/editar)
    public function edit(Package $package)
    {
        return view('packages.edit', compact('package'));
    }

    // Atualizar no banco (PUT /pacotes/{package})
    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'destination' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'days'        => 'required|integer|min:1',
            'image_url'   => 'nullable|url',
        ]);

        $package->update($data);

        return redirect()->route('packages.index')->with('ok', 'Pacote atualizado com sucesso!');
    }

    // Excluir (DELETE /pacotes/{package})
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('packages.index')->with('ok', 'Pacote excluído com sucesso!');
    }
}
