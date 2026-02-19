<?php

namespace App\Http\Controllers;

use App\Models\Proveniencia;
use DB;
use Illuminate\Http\Request;

class ProvenienciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proveniencias = Proveniencia::all();
        return view('proveniencias.index', compact('proveniencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('proveniencias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255|unique:proveniencia',
            'descricao' => 'nullable|string',
        ], [
            'nome.required' => 'O nome da proveniência é obrigatório.',
            'nome.unique' => 'O nome da proveniência já existe.',
            'nome.max' => 'O nome da proveniência deve ter no máximo 50 caracteres.',
            'descricao.string' => 'A descrição deve ser uma string válida.',
        ]);

        Proveniencia::create($validatedData);

        return redirect()->route('proveniencias.index')
                         ->with('success', 'Proveniência criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $proveniencia = Proveniencia::findOrFail($id);
        return view('proveniencias.show', compact('proveniencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $proveniencia = Proveniencia::findOrFail($id);
        return view('proveniencias.edit', compact('proveniencia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveniencia $proveniencia)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:50|unique:proveniencia,nome,' . $proveniencia->id,
            'descricao' => 'nullable|string',
        ], [
            'nome.required' => 'O nome da proveniência é obrigatório.',
            'nome.unique' => 'O nome da proveniência já existe.',
            'nome.max' => 'O nome da proveniência deve ter no máximo 50 caracteres.',
            'descricao.string' => 'A descrição deve ser uma string válida.',
        ]);

        $proveniencia->update($validatedData);

        return redirect()->route('proveniencias.index')
                         ->with('success', 'Proveniência atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveniencia $proveniencia)
    {
        $proveniencia->delete();

        return redirect()->route('proveniencias.index')
                         ->with('success', 'Proveniência eliminada com sucesso.');
    }

    public function reports() {
        $chartsData = $this->getChartsData();
        return view('proveniencias.reports', compact('chartsData'));
    }

    private function getChartsData()
    {
        $topProveniencia = DB::table('proveniencia')
        ->join('partners', 'partners.proveniencia_id', '=', 'proveniencia.id')
        ->select('proveniencia.nome', DB::raw('COUNT(partners.id) as total_parceiros'))
        ->groupBy('proveniencia.id', 'proveniencia.nome')
        ->orderByDesc('total_parceiros')
        ->limit(10)
        ->get();


        $totalDeParceirosPorProveniencia = DB::table('proveniencia')
        ->join('partners', 'partners.proveniencia_id', '=', 'proveniencia.id')
        ->select('proveniencia.nome', DB::raw('COUNT(partners.id) as total_parceiros'))
        ->groupBy('proveniencia.id', 'proveniencia.nome')
        ->orderByDesc('total_parceiros')
        ->get();

        return compact('topProveniencia', 'totalDeParceirosPorProveniencia');
    }
}
