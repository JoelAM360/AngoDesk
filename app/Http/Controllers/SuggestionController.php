<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuggetionRequest;
use App\Models\Suggestion;
use App\Models\Empresa;
use App\Repositories\SuggestionRepository;
use App\Services\SuggetionService;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{

    protected $suggetionService;
    protected $suggestionRepository;

    public function __construct(
        SuggetionService $suggetionService,
        SuggestionRepository $suggestionRepository
    ) {
        $this->suggestionRepository = $suggestionRepository;
        $this->suggetionService = $suggetionService;
    }
    public function index()
    {
        $suggestions = $this->suggestionRepository->getModel();
        return view('partner.suggestions.index', compact('suggestions'));
    }


    public function create()
    {
        return view('partner.suggestions.suggestions_form');
    }

    public function store(SuggetionRequest $request)
    {
        $data = $request->validated();

        $this->suggetionService->create($data);

        return redirect()->route('suggestion.index')
                        ->with('success', 'Sugestões enviadas com sucesso!');
    }

    public function checkSuggestion(Request $request)
    {
        $email = $request->query('email'); // ou $request->get('email')
        $telefone = $request->query('telefone');

        // Exemplo de verificação
        $emailExiste = !empty($email) ? Suggestion::where('email', $email)->exists() : false;
        $telefoneExiste = Suggestion::where('telefone', $telefone)->exists();
        $empresaExiste = Empresa::where('tel_um', $telefone)
        ->OrWhere('tel_dois', $telefone)
        ->OrWhere('email', $email)
        ->exists();

        return response()->json([
            'emailExiste' => $emailExiste,
            'telefoneExiste' => $telefoneExiste,
            'empresaExiste' => $empresaExiste,
        ]);
    }

    public function approveStatus(Request $request, string $id)
    {
        $data = ['partner_id' => $request->partner_id, 'id' => $id];
        $this->suggetionService->addBonusPorIndicar($data);

        return redirect()->route('suggestion.index')
                       ->with('success', 'Sugestões aprovado com sucesso!');
    }

    public function reprovedStatus(Request $request, string $id)
    {
        $this->suggestionRepository->update($id, ['status' => 'rejeitado']);
        return redirect()->route('suggestion.index')
                       ->with('error', 'Sugestão reprovado!');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        $this->suggestionRepository->delete($id);
        return redirect()->route('suggestion.index')
                       ->with('error', 'Sugestão remodvio!');
    }
}
