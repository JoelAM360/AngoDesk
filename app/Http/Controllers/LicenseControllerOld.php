<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\Company;
use App\Models\Partner;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\LicencaEmitada;
use DateTime;
use Exception;

use App\Repositories\LicenseRepository;
use App\Repositories\CompanyRepository;
use App\Services\PartnerBalanceService;

use Source\Api\Core\AsymmetricCrypto;
use Source\Api\Core\LicenciValid;

class LicenseController extends Controller
{
    private LicenciValid $licenciValid;
    protected $balanceService;

    public function __construct(LicenciValid $licenciValid, PartnerBalanceService $balanceService)
    {
        $this->licenciValid = $licenciValid;
        $this->balanceService = $balanceService;
        $this->middleware('permission:view licenses')->only('index', 'show');
        $this->middleware('permission:issue licenses')->only('create', 'store');
        $this->middleware('permission:renew licenses')->only('renew', 'processRenewal');
        $this->middleware('permission:block licenses')->only('toggleStatus');
        $this->middleware('permission:view license status')->only('status');
        $this->middleware('permission:view license reports')->only('reports');
    }

    public function index()
    {
        $query = License::query();


        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;
            $technician_id = null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;

                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;

                $query->where('technician_id', $technician_id);
            }

            $query->where('partner_id', $partner_id);
        }

        $query->with(['company', 'partner']);
        $licencas = $query->orderBy('created_at', 'desc')->get();

        // Passando os dados para a view
        return view('linceses.index', compact('licencas'));
    }

    public function show($id)
    {

        // Buscar uma licença específica
        $licenca = License::with(['company', 'partner'])->find($id);

        if (!$licenca)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');
        }

        return view('linceses.show', compact('licenca'));
    }

    /**
     * Mostra o formulário para criar uma nova licença
     */
    public function create()
    {
        // Buscar todas as empresas para o dropdown
        $empresas = DB::connection('mysql_secondary')
            ->table('empresa')
            ->select('id', 'nome', 'nif')
            ->orderBy('nome')
            ->get();

        return view('linceses.create', compact('empresas'));
    }

    /**
     * Verifica se a empresa já tem uma licença ativa para o mesmo módulo com mais de 20 dias restantes
     * 
     * @param int|null $companyId ID da empresa
     * @param string $nif NIF da empresa
     * @param string $modulo Módulo da licença
     * @return bool|array Retorna false se não houver restrição ou um array com os detalhes da licença existente
     */
    private function checkExistingActiveLicense($companyId, $nif, $modulo)
    {
        $existingLicense = null;

        // Primeiro verificar se existe a empresa com este NIF
        $company = Company::where('nif', (string)$nif)->first();
        if ($company)
        {
            // Verificar licenças para esta empresa
            $existingLicense = License::where('company_id', $company->id)
                ->where('modulo', $modulo)
                ->where('estado', 'Activo')
                ->first();
        }

        // dd($companyId, $nif, $modulo);

        // Se não encontrou no sistema novo, verificar no sistema legado
        if (!$existingLicense)
        {
            // Buscar empresa pelo NIF no sistema legado
            $legacyCompany = DB::connection('mysql_secondary')
                ->table('empresa')
                ->where('nif', $nif)
                ->first();

            if ($legacyCompany)
            {
                // Buscar licença pelo ID da empresa no sistema legado
                $existingLicense = License::where('cod_empresa', $legacyCompany->id)
                    ->where('modulo', $modulo)
                    ->where('estado', 'Activo')
                    ->first();
            }
        }


        // dd($companyId, $nif, $modulo,  $company);

        // Se encontrou uma licença, verificar quantos dias restam
        if ($existingLicense)
        {
            $dataRenovacao = new \DateTime($existingLicense->data_renovacao);
            $hoje = new \DateTime();

            // Verificar se a data de renovação é no futuro
            if ($dataRenovacao > $hoje)
            {
                $diasRestantes = $hoje->diff($dataRenovacao)->days;

                // Se ainda tiver mais de 20 dias, retorna os detalhes
                if ($diasRestantes > 20)
                {
                    return [
                        'license' => $existingLicense,
                        'remaining_days' => $diasRestantes
                    ];
                }
            }
        }

        return false;
    }

    public function store(Request $request)
    {
        $licenseRepository = new LicenseRepository();
        $companyRepository = new CompanyRepository();
        $partner_id = null;
        $technician_id = null;

        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;
                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;
            }
        }

        $request->validate([
            'dias' => 'nullable|required_without:dias_custom|numeric|min:1',
            'dias_custom' => 'nullable|required_without:dias|numeric|min:1',
            'modulo' => 'required|string',
            'tipo_licenca' => 'required|in:Desktop,Web,Mobile',
            'dispositivos_permitidos' => 'required|integer|min:1',
            'situacao' => 'required|string',
        ], [
            // dias
            'dias.required_without' => 'O campo dias é obrigatório se dias personalizados não for preenchido.',
            'dias.numeric' => 'O campo dias deve ser um número.',
            'dias.min' => 'O campo dias deve ser no mínimo 1.',
        
            // dias_custom
            'dias_custom.required_without' => 'O campo dias personalizados é obrigatório se dias não for preenchido.',
            'dias_custom.numeric' => 'O campo dias personalizados deve ser um número.',
            'dias_custom.min' => 'O campo dias personalizados deve ser no mínimo 1.',
        
            // modulo
            'modulo.required' => 'O campo módulo é obrigatório.',
            'modulo.string' => 'O campo módulo deve ser uma string.',
        
            // tipo_licenca
            'tipo_licenca.required' => 'O campo tipo de licença é obrigatório.',
            'tipo_licenca.in' => 'O tipo de licença deve ser Desktop, Web ou Mobile.',
        
            // dispositivos_permitidos
            'dispositivos_permitidos.required' => 'O campo dispositivos permitidos é obrigatório.',
            'dispositivos_permitidos.integer' => 'O campo dispositivos permitidos deve ser um número inteiro.',
            'dispositivos_permitidos.min' => 'É necessário permitir pelo menos 1 dispositivo.',
        
            // situacao
            'situacao.required' => 'O campo situação é obrigatório.',
            'situacao.string' => 'O campo situação deve ser um texto.',
        ]);
        
        $dias = $request->dias_custom ?? $request->dias;

        $empresa_id = null;
        $nif = null;
        $empresaData = [];

        if ($request->empresa_id)
        {
            // Cliente existente
            $empresa_id = $request->empresa_id;

            // Verificar se a empresa existe no sistema secundário
            $empresa = DB::connection('mysql_secondary')
                ->table('empresa')
                ->where('id', $empresa_id)
                ->first();

            if (!$empresa)
            {
                return redirect()->route('licencas.create')
                    ->with('error', 'Empresa não encontrada.')
                    ->withInput();
            }

            // Garantir que nif seja numérico
            $nif = is_numeric($empresa->nif) ? (int)$empresa->nif : 0;

            // Converte o resultado para um array, caso não seja nulo
            $empresaData = $empresa ? (array)$empresa : [];

            // NOVA VALIDAÇÃO: Verificar se a empresa já tem uma licença ativa para o mesmo módulo
            $existingLicense = $this->checkExistingActiveLicense($empresa_id, (string)$nif, $request->modulo);
            if ($existingLicense)
            {
                return redirect()->route('licencas.create')
                    ->with('error', 'A empresa já possui uma licença ativa para o módulo ' . $request->modulo . ' com ' . $existingLicense['remaining_days'] . ' dias restantes.')
                    ->withInput();
            }

            // Verificar se a empresa já existe no sistema principal
            $company = $companyRepository->findByNif((string)$nif);

            // Se não encontrou pelo NIF, tentar encontrar pelo email
            if (!$company && !empty($empresaData['email']))
            {
                $company = Company::where('email', $empresaData['email'])->first();
            }

            // Se não existir no sistema principal, preparar dados para criar
            if (!$company)
            {
                // Preparar dados da empresa para criar no sistema principal
                $companyData = [
                    'nome' => $empresaData['nome'] ?? 'Empresa ' . $nif,
                    'nif' => (string)$nif,
                    'regime' => $empresaData['regime'] ?? 'Regime Geral',
                    'contacto' => $empresaData['tel_um'] ?? $empresaData['contacto'] ?? '',
                    'email' => $empresaData['email'] ?? '',
                    'provincia' => $empresaData['pais'] ?? 'Angola',
                    'cidade' => $empresaData['cidade'] ?? '',
                    'endereco' => $empresaData['endereco'] ?? '',
                    'razao_social' => $empresaData['razao_social'] ?? '',
                    'cod_fatura' => $empresaData['cod_fatura'] ?? '',
                    'foto' => $empresaData['foto'] ?? null,
                    'nome_proprietario' => $empresa->nome_proprietario ?? '',
                    'numero_proprietario' => $empresa->numero_proprietario ?? '',
                    'tipo_de_negocio' => $empresa->tipo_de_negocio ?? '',
                ];

                // Criar a empresa no sistema principal
                $company = $companyRepository->create($companyData);
            }
        }
        else
        {
            // Novo cliente vindo do formulário
            $request->validate([
                'nome' => 'required|string|max:255',
                'nif' => 'required|string|max:100',
                'nome_proprietario' => 'required|string|max:255',
                'numero_proprietario' => 'required|string|max:50',
                'cod_fatura' => 'required|string|max:100',
                'contacto' => 'required|string|max:40',
                'email' => 'required|email|max:100',
                'pais' => 'required|string|max:100',
                'cidade' => 'required|string|max:200',
                'endereco' => 'required|string',
                'regime' => 'required|string|max:100',
            ], [
                // nome
                'nome.required' => 'O nome da empresa é obrigatório.',
                'nome.string' => 'O nome da empresa deve ser um texto.',
                'nome.max' => 'O nome da empresa não pode exceder 255 caracteres.',
            
                // nif
                'nif.required' => 'O NIF é obrigatório.',
                'nif.string' => 'O NIF deve ser um texto.',
                'nif.max' => 'O NIF não pode exceder 100 caracteres.',
            
                // nome_proprietario
                'nome_proprietario.required' => 'O nome do proprietário é obrigatório.',
                'nome_proprietario.string' => 'O nome do proprietário deve ser um texto.',
                'nome_proprietario.max' => 'O nome do proprietário não pode exceder 255 caracteres.',
            
                // numero_proprietario
                'numero_proprietario.required' => 'O número do proprietário é obrigatório.',
                'numero_proprietario.string' => 'O número do proprietário deve ser um texto.',
                'numero_proprietario.max' => 'O número do proprietário não pode exceder 50 caracteres.',
            
                // cod_fatura
                'cod_fatura.required' => 'O código de fatura é obrigatório.',
                'cod_fatura.string' => 'O código de fatura deve ser um texto.',
                'cod_fatura.max' => 'O código de fatura não pode exceder 100 caracteres.',
            
                // contacto
                'contacto.required' => 'O telefone principal é obrigatório.',
                'contacto.string' => 'O telefone principal deve ser um texto.',
                'contacto.max' => 'O telefone principal não pode exceder 40 caracteres.',
            
                // email
                'email.required' => 'O e-mail é obrigatório.',
                'email.email' => 'Informe um e-mail válido.',
                'email.max' => 'O e-mail não pode exceder 100 caracteres.',
            
                // pais
                'pais.required' => 'O país é obrigatório.',
                'pais.string' => 'O país deve ser um texto.',
                'pais.max' => 'O país não pode exceder 100 caracteres.',
            
                // cidade
                'cidade.required' => 'A cidade é obrigatória.',
                'cidade.string' => 'A cidade deve ser um texto.',
                'cidade.max' => 'A cidade não pode exceder 200 caracteres.',
            
                // endereco
                'endereco.required' => 'O endereço é obrigatório.',
                'endereco.string' => 'O endereço deve ser um texto.',
            
                // regime
                'regime.required' => 'O regime é obrigatório.',
                'regime.string' => 'O regime deve ser um texto.',
                'regime.max' => 'O regime não pode exceder 100 caracteres.',
            ]);
            

            $empresaData = [
                'nome' => $request->nome,
                'nif' => $request->nif,
                'registo_civil' => $request->registo_civil,
                'razao_social' => $request->razao_social,
                'cod_fatura' => $request->cod_fatura,
                'regime' => $request->regime,
                'contacto' => $request->contacto,
                'contacto2' => $request->contacto2 ?? null,
                'email' => $request->email,
                'site' => $request->site,
                'pais' => $request->pais,
                'cidade' => $request->cidade,
                'endereco' => $request->endereco,
                'foto' => $request->hasFile('foto') ? file_get_contents($request->file('foto')->getRealPath()) : null,
                'data' => now(),
                'nome_proprietario' => $request->nome_proprietario ?? '',
                'numero_proprietario' => $request->numero_proprietario ?? '',
                'tipo_de_negocio' => $request->tipo_de_negocio ?? '',
            ];

            $nif = $request->nif;

            $existingLicense = $this->checkExistingActiveLicense(null, (string)$nif, $request->modulo);
            if ($existingLicense)
            {
                return redirect()->route('licencas.create')->with('error', 'Já existe uma licença ativa para o NIF ' . $request->nif . ' no módulo ' . $request->modulo . ' com ' . $existingLicense['remaining_days'] . ' dias restantes.')->withInput();
            }

            try
            {
                DB::beginTransaction();
                DB::connection('mysql_secondary')->beginTransaction();
                
                 // Preparar dados da empresa para criar no sistema principal
                 $companyData = [
                    'nome' => $empresaData['nome'] ?? 'Empresa ' . $nif,
                    'nif' => (string)$nif,
                    'regime' => $empresaData['regime'] ?? 'Regime Geral',
                    'contacto' => $empresaData['tel_um'] ?? $empresaData['contacto'] ?? '',
                    'email' => $empresaData['email'] ?? '',
                    'provincia' => $empresaData['pais'] ?? 'Angola',
                    'cidade' => $empresaData['cidade'] ?? '',
                    'endereco' => $empresaData['endereco'] ?? '',
                    'razao_social' => $empresaData['razao_social'] ?? '',
                    'cod_fatura' => $empresaData['cod_fatura'] ?? '',
                    'foto' => $empresaData['foto'] ?? null,
                    'nome_proprietario' => $request->nome_proprietario ?? '',
                    'numero_proprietario' => $request->numero_proprietario ?? '',
                    'tipo_de_negocio' => $request->tipo_de_negocio ?? '',
                ];

                // Criar a empresa no sistema principal
                $company = $companyRepository->create($companyData);
                $empresaId = $this->salvarEmpresaSecundaria($empresaData);
                //dd($empresaData);
                DB::commit();
                DB::connection('mysql_secondary')->commit();
            }
            catch (\Exception $e)
            {
                DB::rollBack();
                DB::connection('mysql_secondary')->rollBack();

                return redirect()->route('licencas.create')->with('error', 'Erro ao emitir licença: ' . $e->getMessage())->withInput();
            }
        }

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id) {
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance()) {
                // Calcular custo da licença
                $licenseType = strtolower($request->tipo_licenca);
                $licenseCost = $this->balanceService->calculateLicenseCost($partner, $licenseType, $dias);
                
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost)) {
                    return redirect()->route('licencas.create')
                        ->with('error', 'Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        // Emitir a licença
        try
        {
            DB::beginTransaction();

            $dataAtivacao = now();
            $dataRenovacao = (clone $dataAtivacao)->addDays($dias);
            $dispositivo = $_SERVER['HTTP_HOST'] ?? 'Unknown';
            $so = PHP_OS;
            $processador = 'Generico';

            $licencaData = [
                'company_id' => $company->id,
                'partner_id' => $partner_id,
                'technician_id' => $technician_id,
                'cod_empresa' => $empresa_id,
                'tipo_licenca' => $request->tipo_licenca,
                'modulo' => $request->modulo,
                'PC_nome' => $dispositivo,
                'sistema_operativo' => $so,
                'processador' => $processador,
                'hd' => '0',
                'placa' => '0',
                'hash' => License::createLicenseHash($empresaData, $dias),
                'tempo' => AsymmetricCrypto::encrypt($dias),
                'estado' => 'Activo',
                'situacao' => $request->situacao,
                'dispositivos_permitidos' => $request->dispositivos_permitidos,
                'numero_de_usuario' => $request->numero_de_usuario ?? 2,
                'data_activacao' => $dataAtivacao,
                'data_renovacao' => $dataRenovacao,
            ];

            $newLicense = $licenseRepository->create($licencaData);
            $this->insertEmpresaELicencaSecundaria($empresaId, $request->nif,$licencaData);

            // Deduzir saldo do parceiro após criar a licença
            if ($partner_id && $partner && $partner->requiresBalance()) {
                try {
                    $this->balanceService->deductBalanceForLicense($partner, $newLicense, $licenseCost);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->route('licencas.create')
                        ->with('error', 'Erro ao processar pagamento: ' . $e->getMessage())
                        ->withInput();
                }
            }

            DB::commit();

            return redirect()->route('licencas.show', $newLicense->id)->with('success', 'Licença emitida com sucesso.');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->route('licencas.create')->with('error', 'Erro ao emitir licença: ' . $e->getMessage())->withInput();
        }
    }

    private function salvarEmpresaSecundaria(array $companyData): int
    {
        $empresaId = DB::connection('mysql_secondary')->table('empresa')->insertGetId([
            'nome' => $companyData['nome'],
            'nif' => $companyData['nif'],
            'registo_civil' => $companyData['registo_civil'] ?? null,
            'razao_social' => $companyData['razao_social'] ?? '',
            'cod_fatura' => $companyData['cod_fatura'] ?? '',
            'regime' => $companyData['regime'] ?? 'Regime Geral',
            'tel_um' => $companyData['contacto'],
            'tel_dois' => $companyData['contacto2'] ?? null,
            'email' => $companyData['email'],
            'site' => $companyData['site'] ?? '',
            'pais' => $companyData['provincia'] ?? 'Angola',
            'cidade' => $companyData['cidade'] ?? '',
            'rua' => $companyData['endereco'] ?? '',
            'edificio' => '-', // Valor padrão
            'foto' => $companyData['foto'] ?? null,
            'data' => now(),
        ]);

        $pessoaId = DB::connection('mysql_secondary')->table('pessoa')->insertGetId([
            'nome_compl' => $companyData['nome_proprietario'] ?? 'Sem Nome',
            'sexo' => 'Outro',
            'data_nascimento' => '2000-01-01',
            'pais' => $companyData['provincia'] ?? 'Angola',
            'provincia' => $companyData['provincia'] ?? 'Luanda',
            'cidade' => $companyData['cidade'] ?? '',
            'rua' => $companyData['endereco'] ?? '',
            'edificio' => '-',
            'tipo' => 'user',
            'status' => 'Activo',
            'email' => $companyData['email'],
            'telefone' => $companyData['contacto'],
            'id_empresa' => $empresaId,
            'data_creat' => now(),
        ]);

        DB::connection('mysql_secondary')->table('p_acesso')->insert([
            'id_pessoa' => $pessoaId,
            'username' => $companyData['email'],
            'password' => bcrypt('1234'),
            'grupo' => 'Administrador',
            'estado' => 'Activo',
            'acesso' => 1,
            'pos' => 0,
            'id_empresa' => $empresaId,
            'data' => now(),
        ]);

        return $empresaId;
    }

    private function insertEmpresaELicencaSecundaria($empresaId,$nif, array $licencaData): void
    {
        // Inserir licença associada
        DB::connection('mysql_secondary')->table('ep_config')->insert([
            'modulo' => $licencaData['modulo'],
            'licenca' => $licencaData['hash'],
            'tempo' => $licencaData['tempo'],
            'cod_empresa' => $empresaId, // link com empresa criada
            'nif' => $nif,
            'tipo_licenca' => $licencaData['tipo_licenca'] ?? 'Desktop',
            'situacao' => $licencaData['situacao'] ?? 'Teste',
            'status' => $licencaData['status'] ?? 'Activo',
            'dispositivos_permitidos' => $licencaData['dispositivos_permitidos'] ?? 1,
            'parceiro' => $licencaData['parceiro'] ?? 'APTO',
            'dispositivo' => $licencaData['dispositivo'] ?? null,
            'SO' => $licencaData['SO'] ?? null,
            'processador' => $licencaData['processador'] ?? null,
            'data_activacao' => $licencaData['data_activacao'] ?? now(),
            'data_renovacao' => $licencaData['data_renovacao'] ?? now()->addDays(30),
            'data_update' => now(),
            'data_criate' => now(),
        ]);

    }



    public function toggleStatus($id)
    {
        // Buscar a licença
        $licenca = License::find($id);



        if (!$licenca)
        {
            return redirect()->route('licenses.index')
                ->with('error', 'Licença não encontrada.');
        }

        // Alternar entre Ativo e Suspenso
        $novoStatus = $licenca->estado === 'Activo' ? 'Bloqueado' : 'Activo';
        $licenca->estado = $novoStatus;
        #dd($licenca);
        // Atualizar o status da licença
        $licenca->save();
        /*DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->update([
                'status' => $novoStatus,
                'data_update' => now()
            ]);*/

        $mensagem = $novoStatus === 'Activo' ? 'Licença ativada com sucesso.' : 'Licença bloqueada com sucesso.';

        return redirect()->route('licencas.index')
            ->with('success', $mensagem);
    }

    public function extend($id)
    {
        // Buscar a licença
        $licenca = License::with(['company', 'partner'])->find($id);
        $companyLegend = [];
        if (!$licenca)
        {
            $licenca = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->join('empresa', 'ep_config.cod_empresa', '=', 'empresa.id')
            ->where('id_confi', $id)
            ->orWhere('cod_empresa', $id)
            ->first();

            if ($licenca)
            {
                #dd($licenca);
                $companyLegend = $licenca;
                // Se encontrou na tabela ep_config, criar um novo objeto License
                $licenseData = new License();

                // Ajustar os dados da licença para o formato do modelo License
                $licenseData->id = $licenca->id_confi;
                $licenseData->partner_id = null; // Adicione conforme necessário
                $licenseData->technician_id = null; // Adicione conforme necessário
                $licenseData->tipo_licenca = $licenca->tipo_licenca;
                $licenseData->data_activacao = $licenca->data_activacao;
                $licenseData->modulo = $licenca->modulo;
                $licenseData->PC_nome = $licenca->dispositivo;
                $licenseData->sistema_operativo = $licenca->SO;
                $licenseData->processador = $licenca->processador;
                $licenseData->hd = null; // Adicione conforme necessário
                $licenseData->placa = null; // Adicione conforme necessário
                $licenseData->situacao = $licenca->situacao;
                $licenseData->hash = $licenca->licenca; // Pode ser o valor da licença criptografada
                $licenseData->tempo = $licenca->tempo;
                $licenseData->estado = $licenca->status;
                $licenseData->data_renovacao = $licenca->data_renovacao;
                $licenseData->cod_empresa = $licenca->cod_empresa;
                $licenseData->dispositivos_permitidos = $licenca->dispositivos_permitidos;
                $licenseData->numero_de_usuario = null; // Adicione conforme necessário

                $licenca = $licenseData;
            }
            else
            {
                // Caso não encontre a licença em nenhum lugar
                return redirect()->route('licenses.index')
                    ->with('error', 'Licença não encontrada.');
            }

        }
        return view('linceses.extend', compact('licenca', 'companyLegend'));
    }


    public function processExtend(Request $request, $id)
    {
        // Inject the repositories
        $licenseRepository = new LicenseRepository();
        $companyRepository = new CompanyRepository();
        $partner_id = null;
        $technician_id = null;

        // Check user level and set partner/technician information
        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;
                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;
            }
        }

        $resetDays = false;
        $request->validate([
            'dias' => 'nullable|integer|min:1',
            'dias_custom' => 'nullable|integer|min:1',
        ]);

        // Determine if we should reset days
        if (isset($request->resetDays))
        {
            $resetDays = true;
        }

        // Determine the number of days to extend
        $days = isset($request->dias_custom) ? $request->dias_custom : $request->dias;

        // Verificar saldo do parceiro antes de emitir a licença
        if ($partner_id)
        {
            $partner = Partner::find($partner_id);
            if ($partner && $partner->requiresBalance())
            {
                // Calcular custo da licença
                $licenseType = strtolower($request->tipo_licenca);
                $licenseCost = $this->balanceService->calculateLicenseCost($partner, $licenseType, $days);

                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return redirect()->route('licencas.create')
                        ->with('error', 'Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                        ->withInput();
                }
            }
        }

        try
        {
            DB::beginTransaction();

            // Atualizar os dados na BD Secundária (sistema legado)
            $licenca = $this->licenciValid->renovarLicenca($id, $days, $resetDays);

            if (!$licenca)
            {
                // Buscar a licença
                $licenca = License::with(['company', 'partner'])->find($id);

                // Definir datas
                $horaAtual = (new DateTime())->format('H');
                $minutoAtual = (new DateTime())->format('i');
                $segundoAtual = (new DateTime())->format('s');

                $dataAtivacao = $resetDays ? now() : new DateTime($licenca->data_activacao);
                $dataRenovacao = new DateTime($licenca->data_renovacao);

                $dataClone = clone $dataRenovacao;

                // Adicionar os dias sem perder a hora original
                $dataClone->modify('+' . $days . ' days');

                // Reaplicar a hora original
                $dataClone->setTime($horaAtual, $minutoAtual, $segundoAtual);
                $qtd_dias = $dataAtivacao->diff($dataClone)->days;

                // Cria novo hash para a licença
                $novaLicenca = $licenca->company->nif . ";tempo:{$qtd_dias};data_inicial:" . date("Y-m-d") . ";data_expira:" . date('Y-m-d', strtotime("+{$qtd_dias} days"));
                $licencaEncriptada = AsymmetricCrypto::encrypt($novaLicenca);

                // Encontrar a licença correspondente no novo sistema
                $newLicense = $licenseRepository->findByCompanyCode($licenca->company->nif);

                if ($newLicense)
                {
                    // Atualizar a licença no novo sistema
                    $licenseRepository->update($newLicense->id, [
                        'hash' => $licencaEncriptada,
                        'tempo' => AsymmetricCrypto::encrypt((string)$days),
                        'estado' => 'Activo',
                        'data_activacao' => $dataAtivacao,
                        'data_renovacao' => $dataClone,
                        'updated_at' => now()
                    ]);
                }
            }
            else
            {
                // Buscar licença no sistema legado
                $licenca = DB::connection('mysql_secondary')
                    ->table('ep_config')
                    ->join('empresa', 'ep_config.cod_empresa', '=', 'empresa.id')
                    ->where('id_confi', $id)
                    ->first();

                // Obter os dados da empresa
                $empresa = DB::connection('mysql_secondary')
                    ->table('empresa')
                    ->where('id', $licenca->cod_empresa)
                    ->first();

                if (!$empresa)
                {
                    DB::rollBack();
                    return redirect()->route('licencas.index')
                        ->with('error', 'Empresa não encontrada no sistema legado.');
                }

                // Garantir que nif seja numérico
                $nif = is_numeric($empresa->nif) ? (int)$empresa->nif : 0;

                // Verificar se a empresa existe no novo sistema
                $company = $companyRepository->findByNif((string)$nif);

                if (!$company)
                {
                    // Criar a empresa no novo sistema
                    $companyData = [
                        'nome' => $empresa->nome ?? 'Empresa ' . $nif,
                        'nif' => (string)$nif,
                        'regime' => $empresa->regime ?? 'Regime Geral',
                        'contacto' => $empresa->tel_um ?? '',
                        'email' => $empresa->email ?? '',
                        'provincia' => $empresa->pais ?? 'Angola',
                        'cidade' => $empresa->cidade ?? 'N/A',
                        'endereco' => $empresa->endereco ?? 'N/A',
                        'nome_proprietario' => $empresa->nome_proprietario ?? '',
                        'numero_proprietario' => $empresa->numero_proprietario ?? '',
                        'tipo_de_negocio' => $empresa->tipo_de_negocio ?? '',
                    ];

                    $company = $companyRepository->create($companyData);
                }

                // Detectar informações do ambiente
                $dispositivo = $licenca->dispositivo ?? ($_SERVER['HTTP_HOST'] ?? 'Unknown');
                $so = $licenca->SO ?? PHP_OS;
                $processador = $licenca->processador ?? 'Generico';

                // Criar nova licença no novo sistema
                $newLicenseData = [
                    'company_id' => $company->id,
                    'partner_id' => $partner_id,
                    'technician_id' => $technician_id,
                    'cod_empresa' => $licenca->cod_empresa,
                    'tipo_licenca' => $licenca->tipo_licenca,
                    'modulo' => $licenca->modulo,
                    'PC_nome' => $dispositivo,
                    'sistema_operativo' => $so,
                    'processador' => $processador,
                    'hd' => '0', // Valor padrão
                    'placa' => '0', // Valor padrão
                    'hash' => $licenca->licenca,
                    'tempo' => $licenca->tempo,
                    'estado' => 'Activo',
                    'data_activacao' => $licenca->data_activacao,
                    'data_renovacao' => $licenca->data_renovacao,
                ];

                #dd($newLicenseData);
                // Agora cria a licença no novo sistema
                $licenseRepository->create($newLicenseData);
            }

            DB::commit();

            // Deduzir saldo do parceiro após criar a licença
            if ($partner_id && $partner && $partner->requiresBalance())
            {
                try
                {
                    $this->balanceService->deductBalanceForLicense($partner, $newLicense, $licenseCost);
                }
                catch (\Exception $e)
                {
                    DB::rollBack();
                    return redirect()->route('licencas.create')
                        ->with('error', 'Erro ao processar pagamento: ' . $e->getMessage())
                        ->withInput();
                }
            }

            return redirect()->route('licencas.index')
                ->with('success', 'Licença estendida com sucesso por ' . $days . ' dias.');

        }
        catch (\Exception $e)
        {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error('Erro ao estender licença: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());

            return redirect()->route('licencas.index')
                ->with('error', 'Erro ao estender licença: ' . $e->getMessage());
        }
    }

    // Atualização do método de renovação para comparar com a emissão de nova licença
    public function renew($id)
    {
        // Buscar a licença
        $licenca = License::with(['company', 'partner'])->find($id);

        if (!$licenca)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');
        }

        return view('linceses.renew', compact('licenca'));
    }

    public function processRenew(Request $request, $id)
    {
        // Inject repositories
        $licenseRepository = new LicenseRepository();
        $companyRepository = new CompanyRepository();
        $partner_id = null;
        $technician_id = null;

        // Check user level and set partner/technician information
        if (auth()->user()->level == 1 || auth()->user()->level == 2)
        {
            $partner = auth()->user()->loadMissing('partner')->partner;
            $partner_id = $partner ? $partner->id : null;

            if (auth()->user()->loadMissing('technician')->technician)
            {
                $technician = auth()->user()->technician;
                $technician_id = $technician ? $technician->id : null;
                $partner_id = $technician->partner_id;
            }
        }

        $request->validate([
            'dias' => 'required|integer|min:1',
        ]);

        $days = $request->dias;

        try
        {
            DB::beginTransaction();

            // Atualizar a licença no sistema legado
            $licenca = $this->licenciValid->renovarLicenca($id, $days, false);

            if (!$licenca)
            {
                // Buscar a licença
                $licenca = License::with(['company', 'partner'])->find($id);
            }

            // Definir datas
            $horaAtual = (new DateTime())->format('H');
            $minutoAtual = (new DateTime())->format('i');
            $segundoAtual = (new DateTime())->format('s');

            $dataAtivacao = now();
            $dataRenovacao = new DateTime($licenca->data_renovacao);

            $dataClone = clone $dataRenovacao;

            // Capturar a hora, minutos e segundos atuais
            $horaAtual = (new DateTime())->format('H');
            $minutoAtual = (new DateTime())->format('i');
            $segundoAtual = (new DateTime())->format('s');

            // Adicionar os dias sem perder a hora original
            $dataClone->modify('+' . $days . ' days');

            // Reaplicar a hora original
            $dataClone->setTime($horaAtual, $minutoAtual, $segundoAtual);
            $qtd_dias = $dataAtivacao->diff($dataClone)->days;

            #dd($days);
            // Cria novo hash para a licença
            $novaLicenca = $licenca->company->nif . ";tempo:{$qtd_dias};data_inicial:" . date("Y-m-d") . ";data_expira:" . date('Y-m-d', strtotime("+{$qtd_dias} days"));
            $licencaEncriptada = AsymmetricCrypto::encrypt($novaLicenca);

            // Definir datas
            $dataAtivacao = now();
            $dataRenovacao = (clone $dataAtivacao)->addDays($days);

            // Verificar saldo do parceiro antes de emitir a licença
            if ($partner_id)
            {
                $partner = Partner::find($partner_id);
                if ($partner && $partner->requiresBalance())
                {
                    // Calcular custo da licença
                    $licenseType = strtolower($request->tipo_licenca);
                    $licenseCost = $this->balanceService->calculateLicenseCost($partner, $licenseType, $days);

                    // Verificar se o parceiro tem saldo suficiente
                    if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                    {
                        return redirect()->route('licencas.create')
                            ->with('error', 'Saldo insuficiente para emitir a licença. Saldo atual: ' . $partner->formatted_balance . '. Custo da licença: AOA ' . number_format($licenseCost, 2, ',', '.'))
                            ->withInput();
                    }
                }
            }
            // Encontrar a licença correspondente no novo sistema
            $newLicense = $licenseRepository->findByCompanyCode($licenca->cod_empresa);

            if ($newLicense)
            {
                // Atualizar a licença no novo sistema
                $licenseRepository->update($newLicense->id, [
                    'tempo' => AsymmetricCrypto::encrypt((string)$days),
                    'estado' => 'Activo',
                    'data_activacao' => $dataAtivacao,
                    'data_renovacao' => $dataRenovacao,
                    'updated_at' => now()
                ]);
            }
            else
            {


                // Garantir que nif seja numérico
                $nif = is_numeric($licenca->company->nif) ? (int)$licenca->company->nif : 0;

                // Verificar se a empresa existe no novo sistema
                $company = $companyRepository->findByNif((string)$nif);

                if (!$company)
                {
                    // Criar a empresa no novo sistema
                    $companyData = [
                        'nome' => $empresa->nome ?? 'Empresa ' . $nif,
                        'nif' => (string)$nif,
                        'regime' => $empresa->regime ?? 'Regime Geral',
                        'contacto' => $empresa->contacto ?? '',
                        'email' => $empresa->email ?? '',
                        'provincia' => $empresa->pais ?? 'Angola',
                        'cidade' => $empresa->cidade ?? '',
                        'endereco' => $empresa->endereco ?? '',
                        'nome_proprietario' => $empresa->nome_proprietario ?? '',
                        'numero_proprietario' => $empresa->numero_proprietario ?? '',
                        'tipo_de_negocio' => $empresa->tipo_de_negocio ?? '',
                    ];

                    $company = $companyRepository->create($companyData);
                }

                // Detectar informações do ambiente
                $dispositivo = $legacyLicense->dispositivo ?? ($_SERVER['HTTP_HOST'] ?? 'Unknown');
                $so = $legacyLicense->SO ?? PHP_OS;
                $processador = $legacyLicense->processador ?? 'Generico';

                // Criar nova licença no novo sistema
                $newLicenseData = [
                    'company_id' => $company->id,
                    'partner_id' => $partner_id,
                    'technician_id' => $technician_id,
                    'cod_empresa' => $licenca->cod_empresa,
                    'tipo_licenca' => $licenca->tipo_licenca,
                    'modulo' => $licenca->modulo,
                    'PC_nome' => $dispositivo,
                    'sistema_operativo' => $so,
                    'processador' => $processador,
                    'hd' => '0', // Valor padrão
                    'placa' => '0', // Valor padrão
                    'hash' => $licencaEncriptada,
                    'tempo' => AsymmetricCrypto::encrypt((string)$days),
                    'estado' => 'Activo',
                    'data_activacao' => $dataAtivacao,
                    'data_renovacao' => $dataRenovacao,
                ];

                $licenseRepository->create($newLicenseData);
            }

            DB::commit();

            // Deduzir saldo do parceiro após criar a licença
            if ($partner_id && $partner && $partner->requiresBalance())
            {
                try
                {
                    $this->balanceService->deductBalanceForLicense($partner, $newLicense, $licenseCost);
                }
                catch (\Exception $e)
                {
                    DB::rollBack();
                    return redirect()->route('licencas.create')
                        ->with('error', 'Erro ao processar pagamento: ' . $e->getMessage())
                        ->withInput();
                }
            }

            return redirect()->route('licencas.show', $id)
                ->with('success', 'Licença renovada com sucesso por ' . $days . ' dias.');
        }
        catch (\Exception $e)
        {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error('Erro ao renovar licença: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());

            return redirect()->route('licencas.index')
                ->with('error', 'Erro ao renovar licença: ' . $e->getMessage());
        }
    }


    public function search(Request $request)
    {
        $searchType = $request->search_type;
        $searchValue = $request->search_value;

        // Construir a consulta baseada no tipo de busca
        $query = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->join('empresa', 'ep_config.cod_empresa', '=', 'empresa.id')
            ->select(
                'ep_config.*',
                'empresa.nome',
                'empresa.nif',
                'empresa.email',
                'empresa.contacto',
                'empresa.cidade'
            );

        switch ($searchType)
        {
            case 'id':
                $query->where('ep_config.id_confi', $searchValue);
                break;
            case 'nome':
                $query->where('empresa.nome', 'like', '%' . $searchValue . '%');
                break;
            case 'nif':
                $query->where('empresa.nif', 'like', '%' . $searchValue . '%');
                break;
            case 'email':
                $query->where('empresa.email', 'like', '%' . $searchValue . '%');
                break;
            default:
                // Busca genérica se nenhum tipo específico for selecionado
                $query->where(function ($q) use ($searchValue)
                {
                    $q->where('ep_config.id_confi', 'like', '%' . $searchValue . '%')
                        ->orWhere('empresa.nome', 'like', '%' . $searchValue . '%')
                        ->orWhere('empresa.nif', 'like', '%' . $searchValue . '%')
                        ->orWhere('empresa.email', 'like', '%' . $searchValue . '%');
                });
        }

        $linceses = $query->get();

        return view('linceses.index', compact('linceses'));
    }

    /**
     * Remove a licença do sistema
     */
    public function destroy($id)
    {
        // Verifica se a licença existe
        $licenca = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->first();

        if (!$licenca)
        {
            return redirect()->route('licencas.index')
                ->with('error', 'Licença não encontrada.');
        }

        // Excluir a licença
        DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->delete();

        return redirect()->route('licencas.index')
            ->with('success', 'Licença excluída com sucesso.');
    }
}