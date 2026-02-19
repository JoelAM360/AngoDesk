<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{

    /**
     * Exclui uma empresa do sistema (cuidado com referências em licenças)
     * 
     * @param int $id ID da empresa
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Verificar se a empresa existe
        $empresa = DB::connection('mysql_secondary')
            ->table('empresa')
            ->where('id', $id)
            ->first();

        if (!$empresa)
        {
            return redirect()->route('licencas.empresas')
                ->with('error', 'Empresa não encontrada.');
        }

        // Verificar se existem licenças associadas a esta empresa
        $licencasCount = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('cod_empresa', $id)
            ->count();

        if ($licencasCount > 0)
        {
            return redirect()->route('licencas.empresas')
                ->with('error', 'Não é possível excluir esta empresa pois existem ' . $licencasCount . ' licenças associadas a ela.');
        }

        try
        {
            // Excluir a empresa
            DB::connection('mysql_secondary')
                ->table('empresa')
                ->where('id', $id)
                ->delete();

            return redirect()->route('licencas.empresas')
                ->with('success', 'Empresa excluída com sucesso.');

        }
        catch (Exception $e)
        {
            return redirect()->route('licencas.empresas')
                ->with('error', 'Erro ao excluir empresa: ' . $e->getMessage());
        }
    }

    /**
     * Mostra o formulário para editar uma empresa
     * 
     * @param int $id ID da empresa
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        // Buscar a empresa pelo ID
        $empresa = DB::table('companies')
            ->where('id', $id)
            ->first();

        if (!$empresa)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Empresa não encontrada.');
        }

        return view('company.edit', compact('empresa'));
    }

    /**
     * Atualiza os dados da empresa no banco de dados
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id ID da empresa
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {

        // Validar os campos
        $request->validate([
            'nome'        => 'required|string|max:255',
            'nif'         => 'required|string',
            'cod_fatura'  => 'required|string|max:100',
            'regime'      => 'required|string|max:200',
            'contacto'    => 'required|string|max:40',
            'email'       => 'required|email|max:100',
            'site'        => 'required|string|max:100',
            'provincia'   => 'required|string|max:100',
            'cidade'      => 'required|string|max:200',
            'endereco'    => 'required|string',
        ], [
            // nome
            'nome.required' => 'O nome da empresa é obrigatório.',
            'nome.string'   => 'O nome da empresa deve ser um texto.',
            'nome.max'      => 'O nome da empresa não pode exceder 255 caracteres.',
        
            // nif
            'nif.required' => 'O NIF é obrigatório.',
            'nif.string'   => 'O NIF deve ser um texto.',
        
            // cod_fatura
            'cod_fatura.required' => 'O código de fatura é obrigatório.',
            'cod_fatura.string'   => 'O código de fatura deve ser um texto.',
            'cod_fatura.max'      => 'O código de fatura não pode exceder 100 caracteres.',
        
            // regime
            'regime.required' => 'O regime é obrigatório.',
            'regime.string'   => 'O regime deve ser um texto.',
            'regime.max'      => 'O regime não pode exceder 200 caracteres.',
        
            // contacto
            'contacto.required' => 'O telefone principal é obrigatório.',
            'contacto.string'   => 'O telefone principal deve ser um texto.',
            'contacto.max'      => 'O telefone principal não pode exceder 40 caracteres.',
        
            // email
            'email.required' => 'O e‑mail é obrigatório.',
            'email.email'    => 'Informe um e‑mail válido.',
            'email.max'      => 'O e‑mail não pode exceder 100 caracteres.',
        
            // site
            'site.required' => 'O site é obrigatório.',
            'site.string'   => 'O site deve ser um texto.',
            'site.max'      => 'O site não pode exceder 100 caracteres.',
        
            // provincia
            'provincia.required' => 'A província é obrigatória.',
            'provincia.string'   => 'A província deve ser um texto.',
            'provincia.max'      => 'A província não pode exceder 100 caracteres.',
        
            // cidade
            'cidade.required' => 'A cidade é obrigatória.',
            'cidade.string'   => 'A cidade deve ser um texto.',
            'cidade.max'      => 'A cidade não pode exceder 200 caracteres.',
        
            // endereco
            'endereco.required' => 'O endereço é obrigatório.',
            'endereco.string'   => 'O endereço deve ser um texto.',
        ]);
        


        // Verificar se a empresa existe
        $empresa = DB::table('companies')
            ->where('id', $id)
            ->first();


        if (!$empresa)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Empresa não encontrada.');
        }

        // Preparar dados para atualização
        $empresaData = [
            'nome' => $request->nome,
            'nif' => $request->nif,
            'registo_civil' => $request->registo_civil,
            'razao_social' => $request->razao_social,
            'cod_fatura' => $request->cod_fatura,
            'regime' => $request->regime,
            'contacto' => $request->contacto,
            'contacto2' => $request->contacto2,
            'email' => $request->email,
            'site' => $request->site,
            'provincia' => $request->provincia,
            'cidade' => $request->cidade,
            'endereco' => $request->endereco,
            'nome_proprietario' => $request->nome_proprietario ?? '',
            'numero_proprietario' => $request->numero_proprietario ?? '',
            'tipo_de_negocio' => $request->tipo_de_negocio ?? '',
        ];

        // Processar logo da empresa, se fornecido
        if ($request->hasFile('foto'))
        {
            $foto = $request->file('foto');
            if ($foto->isValid())
            {
                $fotoContent = file_get_contents($foto->getRealPath());
                $empresaData['foto'] = $fotoContent;
            }
        }

        try
        {
            // Atualizar empresa
            DB::table('companies')
                ->where('id', $id)
                ->update($empresaData);


            return redirect()->route('licencas.index', $id)
                ->with('success', 'Dados da empresa atualizados com sucesso.');

        }
        catch (Exception $e)
        {
            return redirect()->route('licencas.edit-empresa', $id)
                ->with('error', 'Erro ao atualizar dados da empresa: ' . $e->getMessage())
                ->withInput();
        }
    }



    /**
     * Lista todas as empresas cadastradas
     * 
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Parâmetros de busca
        $search = $request->input('search');

        // Consulta base
        $query = DB::connection('mysql_secondary')
            ->table('empresa');

        // Aplicar filtro de busca se fornecido
        if ($search)
        {
            $query->where(function ($q) use ($search)
            {
                $q->where('nome', 'like', "%{$search}%")
                    ->orWhere('nif', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('cidade', 'like', "%{$search}%");
            });
        }

        // Ordenar e paginar resultados
        $empresas = $query->orderBy('nome')
            ->paginate(15);

        // Contar licenças por empresa
        $empresaIds = $empresas->pluck('id')->toArray();

        $licencasCounts = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->whereIn('cod_empresa', $empresaIds)
            ->select('cod_empresa', DB::raw('count(*) as total'))
            ->groupBy('cod_empresa')
            ->pluck('total', 'cod_empresa')
            ->toArray();

        return view('company.index', compact('empresas', 'licencasCounts', 'search'));
    }

    /**
     * Mostra os detalhes de uma empresa
     * 
     * @param int $id ID da empresa
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Buscar a empresa pelo ID
        $empresa = DB::connection('mysql_secondary')
            ->table('empresa')
            ->where('id', $id)
            ->first();

        if (!$empresa)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Empresa não encontrada.');
        }

        // Buscar as licenças associadas a esta empresa
        $licencas = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('cod_empresa', $id)
            ->get();

        return view('company.show', compact('empresa', 'licencas'));
    }
}
