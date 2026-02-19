<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use DB;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellers = Seller::with('partner')->get();
        return view('sellers.index', compact('sellers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sellers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|max:20',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.email' => 'O email deve ser um endereço de email válido.',
            'phone.max' => 'O telefone não pode ter mais de 20 caracteres.',  
        ]);

        //Salvar o vendedor no banco de dados
        Seller::create($data);
        return redirect()->route('sellers.index')->with('success', 'Vendedor criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $seller = Seller::findOrFail($id);
        if(!$seller) {
            return redirect()->back()->withErrors(['error' => 'Vendedor não encontrado.']);
        }

        return view('sellers.show', compact('seller'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $seller = Seller::findOrFail($id);
        if(!$seller) {
            return redirect()->back()->withErrors(['error' => 'Vendedor não encontrado.']);
        }

        return view('sellers.edit', compact('seller'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|max:20',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.email' => 'O email deve ser um endereço de email válido.',
            'phone.max' => 'O telefone não pode ter mais de 20 caracteres.',  
        ]);

        //Atualizar o vendedor no banco de dados
        $seller = Seller::findOrFail($id);

        if(!$seller) {
            return redirect()->back()->withErrors(['error' => 'Vendedor não encontrado.']);
        }

        $seller->update($data);
        return redirect()->route('sellers.index')->with('success', 'Vendedor atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Excluir o vendedor do banco de dados
        $seller = Seller::findOrFail($id);
        
        if(!$seller) {
            return redirect()->back()->withErrors(['error' => 'Vendedor não encontrado.']);
        }

        $seller->delete();
        return redirect()->route('sellers.index')->with('success', 'Vendedor excluído com sucesso.');
    }

    public function reports() 
    {
        $chartsData = $this->getChartsData();
        return view('sellers.reports', compact('chartsData'));
    }

    private function getChartsData()
    {
        $topSellers = DB::table('sellers')
        ->join('partners', 'partners.seller_id', '=', 'sellers.id')
        ->select('sellers.name', DB::raw('COUNT(partners.id) as total_parceiros'))
        ->groupBy('sellers.id', 'sellers.name')
        ->orderByDesc('total_parceiros')
        ->limit(10)
        ->get();

        $totalDeParceirosPorVendedor = DB::table('sellers')
        ->join('partners', 'partners.seller_id', '=', 'sellers.id')
        ->select('sellers.name', DB::raw('COUNT(partners.id) as total_parceiros'))
        ->groupBy('sellers.id', 'sellers.name')
        ->orderByDesc('total_parceiros')
        ->get();

        return compact('topSellers', 'totalDeParceirosPorVendedor');
    }

}
