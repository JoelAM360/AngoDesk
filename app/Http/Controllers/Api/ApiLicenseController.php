<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\License;
use App\Models\Technician;
use App\Models\User;
use App\Models\Company;
use App\Repositories\LicenseRepository;
use App\Repositories\CompanyRepository;
use App\Services\LicenseService;
use App\Services\PartnerBalanceService;
use Source\Api\Core\AsymmetricCrypto;
use Source\Api\Core\LicenciValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ApiLicenseController extends Controller
{
    private LicenciValid $licenciValid;
    private LicenseRepository $licenseRepository;
    private CompanyRepository $companyRepository;
    private LicenseService $licenseService;
    private PartnerBalanceService $balanceService;

    public function __construct(
        LicenciValid $licenciValid,
        LicenseRepository $licenseRepository,
        CompanyRepository $companyRepository,
        LicenseService $licenseService,
        PartnerBalanceService $balanceService
    ) {
        $this->licenciValid = $licenciValid;
        $this->licenseRepository = $licenseRepository;
        $this->companyRepository = $companyRepository;
        $this->licenseService = $licenseService;
        $this->balanceService = $balanceService;
    }

    /**
     * Verificar credenciais e contrato ativo do parceiro/técnico
     *
     * @param Request $request
     * @return array|null Retorna dados do usuário se válido ou null se inválido
     */
    private function verifyCredentials(Request $request)
    {

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (!Auth::attempt($credentials))
        {
            return null;
        }

        $user = Auth::user();

        // Verificar se o usuário é ativo
        if (!$user->active)
        {
            return null;
        }

        // Verificar se o usuário é um parceiro ou técnico
        $isPartner = $user->loadMissing('partner')->partner !== null;
        $isTechnician = $user->loadMissing('technician')->technician !== null;

        // Verificar contrato ativo para parceiros
        if ($isPartner)
        {
            $partner = $user->loadMissing('partner')->partner;

            if (!$partner)
            {
                return null;
            }

            // Verificar se o parceiro está ativo
            if (!$partner->is_active)
            {
                return null;
            }

            // Verificar datas do contrato se estiverem definidas
            $today = Carbon::today();
            $hasValidContract = true;

            if ($partner->contract_start_date && $partner->contract_end_date)
            {
                $startDate = Carbon::parse($partner->contract_start_date);
                $endDate = Carbon::parse($partner->contract_end_date);

                $hasValidContract = $startDate->lte($today) && $endDate->gte($today);
            }

            if (!$hasValidContract)
            {
                return null;
            }
        }


        // Verificar se o técnico pertence a um parceiro ativo
        if ($isTechnician)
        {
            $technician = $user->loadMissing('technician.partner')->technician;

            // Comente ou remova em produção

            // Verificar se o parceiro associado está ativo
            $partner = $technician->partner;

            if (!$partner || !$partner->is_active)
            {
                return null;
            }

            // Verificar contrato do parceiro
            $today = Carbon::today();
            $hasValidContract = true;

            if ($partner->contract_start_date && $partner->contract_end_date)
            {
                $startDate = Carbon::parse($partner->contract_start_date);
                $endDate = Carbon::parse($partner->contract_end_date);

                $hasValidContract = $startDate->lte($today) && $endDate->gte($today);
            }

            if (!$hasValidContract)
            {
                return null;
            }
        }


        $technicain = $user->technician ? $user->technician->partner_id : null;

        return [
            'user' => $user,
            'partner_id' => $isPartner ? $user->partner->id : $technicain,
            'technician_id' => $isTechnician ? $user->technician->id : null
        ];
    }


    public function generateLicense(Request $request)
    {

        // Validação dos campos básicos
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'dias' => 'required|integer|min:1',
            'modulo' => 'required|string',
            'tipo_licenca' => 'required|in:Desktop,Web,Mobile',
            'dispositivos_permitidos' => 'required|integer|min:1',
            'situacao' => 'required|string'
        ]);

        if ($validator->fails())
        {
            return response()->json([
                'success' => false,
                'message' => 'Dados de licença inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verificar credenciais e contrato ativo
        $userData = $this->verifyCredentials($request);

        if (!$userData)
        {
            return response()->json([
                'success' => false,
                'message' => 'Credenciais inválidas ou usuário sem permissão'
            ], 401);
        }

        $partner_id = $userData['partner_id'];
        $technician_id = $userData['technician_id'];

        //Divisor baseado na quantidade de dias:
        $dias = $request->dias;
        $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
        //Preço Licença:
        $licenseCost = $this->licenseService->priceLicenceOffline($userData['user']->level) / $divisor[$dias] ?? 0;

        if ($partner_id)
        {
            // Verificar saldo do parceiro antes de emitir a licença
            $partner = Partner::find($partner_id);
            if ($partner)
            {
                // Verificar se o parceiro tem saldo suficiente
                if (!$this->balanceService->canEmitLicense($partner, $licenseCost))
                {
                    return response()->json([
                        'success' => false,
                        'message' => 'Saldo insuficiente para emitir a licença. Saldo atual: ' .
                        $partner->formatted_balance . '. Custo da licença: AOA ' .
                        number_format($licenseCost, 2, ',', '.')
                    ], 400);
                }
            }
            else
            {
                return response()->json([
                'success' => false,
                'message' => 'Parceiro não encontrado',
                ], 400);
            }
        }



        // Verificar se é cliente existente ou novo cliente
        if ($request->company_id)
        {
            // Validação para cliente existente
            $validator = Validator::make($request->all(), [
                'company_id' => 'required|exists:companies,id',
            ]);

            if ($validator->fails())
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Empresa não encontrada',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Buscar empresa pelo repository
            $company = $this->companyRepository->findById($request->company_id);

            if (!$company)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Empresa não encontrada'
                ], 404);
            }

            // Garantir que nif seja numérico
            $nif = is_numeric($company->nif) ? (int)$company->nif : 0;

            // Usar dados da empresa para hash
            $empresaData = [
                'nome' => $company->nome,
                'nif' => $company->nif
            ];

            // NOVA VALIDAÇÃO: Verificar se a empresa já tem uma licença ativa para o mesmo módulo
            $existingLicense = $this->checkExistingActiveLicense($company->id, (string)$nif, $request->modulo);
            if ($existingLicense)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'A empresa já possui uma licença ativa para o módulo ' . $request->modulo . ' com ' . $existingLicense['remaining_days'] . ' dias restantes.',
                    'remaining_days' => $existingLicense['remaining_days'],
                    'license_id' => $existingLicense['license']->id
                ], 409); // 409 Conflict
            }
        }
        else
        {
            $validator = Validator::make($request->all(), [
                            'nome' => 'required|string|max:255',
                            'nif' => 'required',
                            'cod_fatura' => 'required|string|max:100',
                            'regime' => 'required|string|max:200',
                            'contacto' => 'required|string|max:40',
                            'email_empresa' => 'required|email|max:100',
                            'site' => 'nullable|string|max:100',
                            'pais' => 'required|string|max:100',
                            'cidade' => 'required|string|max:200',
                            'endereco' => 'required|string',
                        ], [
                            'nome.required' => 'O nome da empresa é obrigatório.',
                            'nif.required' => 'O NIF é obrigatório.',
                            'cod_fatura.required' => 'O código de fatura é obrigatório.',
                            'regime.required' => 'O regime é obrigatório.',
                            'contacto.required' => 'O contacto é obrigatório.',
                            'email_empresa.required' => 'O email da empresa é obrigatório.',
                            'email_empresa.email' => 'Informe um email de empresa válido.',
                            #'email_empresa.unique' => 'Este email de empresa já está em uso.',
                            'site.string' => 'O site deve ser um texto.',
                            'pais.required' => 'O país é obrigatório.',
                            'cidade.required' => 'A cidade é obrigatória.',
                            'endereco.required' => 'O endereço é obrigatório.',
                        ]);



            if ($validator->fails())
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados de empresa inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Preparar dados da empresa para hash
            $empresaData = [
                'nome' => $request->nome,
                'nif' => $request->nif
            ];

            // Garantir que nif seja numérico
            $nif = $request->nif;

            // NOVA VALIDAÇÃO: Verificar se a empresa já tem uma licença ativa para o mesmo módulo
            $existingLicense = $this->checkExistingActiveLicense(null, (string)$nif, $request->modulo);
            if ($existingLicense)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Já existe uma licença ativa para o NIF ' . $nif . ' no módulo ' . $request->modulo . ' com ' . $existingLicense['remaining_days'] . ' dias restantes.',
                    'remaining_days' => $existingLicense['remaining_days'],
                    'license_id' => $existingLicense['license']->id
                ], 409); // 409 Conflict
            }

            // Verificar se a empresa já existe pelo nif
            $company = $this->companyRepository->findByNif((string)$nif);

            // Se não existir, criar nova empresa
            if (!$company)
            {
                $companyData = [
                    'nome' => $request->nome,
                    'nif' => (string)$nif,
                    'regime' => $request->regime,
                    'contacto' => $request->contacto,
                    'email' => $request->email_empresa,
                    'provincia' => $request->pais,
                    'cidade' => $request->cidade,
                    'endereco' => $request->endereco,
                    'razao_social' => $request->razao_social,
                    'cod_fatura' => $request->cod_fatura,
                    'nome_proprietario' => $request->nome_proprietario,
                    'numero_proprietario' => $request->numero_proprietario,
                    'tipo_de_negocio' => $request->tipo_de_negocio,
                ];

                $company = $this->companyRepository->create($companyData);
            }
        }

        // Definir datas
        $dataAtivacao = now();
        $dataRenovacao = (clone $dataAtivacao)->addDays($request->dias);

        // Detectar informações do ambiente
        $dispositivo = $request->dispositivo ?? 'API Request';
        $so = $request->sistema_operativo ?? 'Unknown';
        $processador = $request->processador ?? 'Unknown';

        try
        {
            // Preparar dados para o novo sistema de licenças
            $newLicenseData = [
                'company_id' => $company->id,
                'partner_id' => $userData['partner_id'],
                'technician_id' => $userData['technician_id'],
                'tipo_licenca' => $request->tipo_licenca,
                'modulo' => $request->modulo,
                'PC_nome' => $dispositivo,
                'sistema_operativo' => $so,
                'processador' => $processador,
                'hd' => $request->hd ?? '0', // Valor padrão
                'placa' => $request->placa ?? '0', // Valor padrão
                'hash' => License::createLicenseHash($empresaData, $request->dias),
                'tempo' => AsymmetricCrypto::encrypt($request->dias),
                'estado' => 'Activo',
                'situacao' => $request->situacao,
                'dispositivos_permitidos' => $request->dispositivos_permitidos,
                'numero_de_usuario' => $request->numero_de_usuario ?? 2,
                'data_activacao' => $dataAtivacao,
                'data_renovacao' => $dataRenovacao,
            ];

            // Criar licença usando o repository
            $newLicense = $this->licenseRepository->create($newLicenseData);

            // Deduzir saldo do parceiro após criar a licença
            if ($partner_id && $partner && $newLicense)
            {
                $this->balanceService->deductBalanceForLicense($partner, $licenseCost, $newLicense->id,'Débito por emissão de licença do sistema Desktop');
            }
            else
            {
                return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar licença'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Licença gerada com sucesso',
                'data' => [
                    'license_id' => $newLicense->id,
                    'company' => [
                        'id' => $company->id,
                        'name' => $company->nome,
                        'nif' => $company->nif
                    ],
                    'hash' => $newLicense->hash,
                    'expiration_date' => $newLicense->data_renovacao,
                    'days' => $request->dias,
                    'status' => $newLicense->estado
                ]
            ], 201);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar licença',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    private function checkExistingActiveLicense($companyId, $nif, $modulo)
    {
        $existingLicense = null;

        // Tenta buscar a empresa pelo NIF
        $company = $this->companyRepository->findByNif($nif);
        if ($company)
        {
            $existingLicense = License::where('company_id', $company->id)
                ->where('modulo', $modulo)
                ->where('estado', 'Activo')
                ->where('tipo_licenca', 'Desktop')
                ->orderByDesc('data_renovacao')
                ->first();
        }

        // Se não achou e tiver o ID legado, tenta pelo cod_empresa
        if (!$existingLicense && $companyId)
        {
            $existingLicense = License::where('cod_empresa', $companyId)
                ->where('modulo', $modulo)
                ->where('estado', 'Activo')
                ->where('tipo_licenca', 'Desktop')
                ->orderByDesc('data_renovacao')
                ->first();
        }

        // Se encontrou uma licença, verifica quantos dias restam
        if ($existingLicense)
        {
            $dataRenovacao = new \DateTime($existingLicense->data_renovacao);
            $hoje = new \DateTime();
            $diasRestantes = $hoje->diff($dataRenovacao)->days;

            // Retorna conflito apenas se tiver MAIS DE 20 dias restantes
            if ($diasRestantes > 20 && $dataRenovacao > $hoje)
            {
                return [
                    'license' => $existingLicense,
                    'remaining_days' => $diasRestantes
                ];
            }
        }

        return false;
    }


    /**
     * Ativar uma licença
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function activateLicense(Request $request)
    {
        // Validação dos campos básicos
        $validator = Validator::make($request->all(), [
           // 'email' => 'required|email',
           // 'password' => 'required',
            'hash' => 'required|string',
        ]);

        if ($validator->fails())
        {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }


        try
        {
            // Buscar a licença no sistema atual
            $licenca = $this->licenseRepository->findByHash($request->hash)->first();


            $id = $licenca->id;

            if (!$licenca)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Licença não encontrada'
                ], 404);
            }

            // Cria novo hash para a licença
            $licencaDescriptada = AsymmetricCrypto::decrypt($request->hash);

            $data = explode(';', $licencaDescriptada);

            #dd($data);
            // Preparar dados atualizados
            $licencaData = [
                'hash' => $licenca->hash,
                'tempo' => $data[1],
                'estado' => 'Activo',
                'nif' => $data[0],
                'data_activacao' => $licenca->data_activacao, //$resetDays ? now() : $licenca->data_activacao,
                'data_renovacao' => $licenca->data_renovacao,
                'updated_at' => now()
            ];

            $updatedLicense = $this->licenseRepository->findById($id);

            return response()->json([
                 'success' => true,
                 'message' => 'Licença ativada com sucesso',
                 'data' => [
                     'license_id' => $updatedLicense->id,
                     'company' => [
                         'id' => $updatedLicense->company_id,
                         'name' => $updatedLicense->company->nome,
                         'nif' => $updatedLicense->company->nif
                     ],
                     'placa' => $licenca->placa,
                     'hd' => $licenca->hd,
                     'PC_nome' => $licenca->PC_nome,
                     'hash' => $updatedLicense->hash,
                     'expiration_date' => $updatedLicense->data_renovacao,
                     'status' => $updatedLicense->estado
                 ]
             ], 200);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao ativar licença',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Listar parceiros e seus técnicos
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function listPartners(Request $request)
    {
        // Validação dos campos básicos
        $validator = Validator::make($request->all(), [
           // 'email' => 'required|email',
           // 'password' => 'required',
            'status' => 'nullable|in:active,inactive,all',
            'search' => 'nullable|string',
            'city_id' => 'nullable|integer'
        ]);

        if ($validator->fails())
        {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try
        {
            // Construir a consulta para os parceiros
            $query = Partner::with(['user', 'city', 'technicians.user']);

            // Aplicar filtro de status
            if ($request->has('status'))
            {
                if ($request->status === 'active')
                {
                    $query->where('is_active', true);
                }
                elseif ($request->status === 'inactive')
                {
                    $query->where('is_active', false);
                }
            }

            // Aplicar filtro de pesquisa
            if ($request->has('search') && $request->search)
            {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm)
                {
                    $q->where('company_name', 'like', $searchTerm)
                      ->orWhere('responsible_name', 'like', $searchTerm)
                      ->orWhere('nif', 'like', $searchTerm)
                      ->orWhereHas('user', function ($userQuery) use ($searchTerm)
                      {
                          $userQuery->where('email', 'like', $searchTerm)
                                  ->orWhere('phone', 'like', $searchTerm);
                      });
                });
            }

            // Aplicar filtro de cidade
            if ($request->has('city_id') && $request->city_id)
            {
                $query->where('city_id', $request->city_id);
            }

            // Buscar todos os parceiros
            $partners = $query->orderBy('company_name')->get();

            // Formatar os dados para a resposta
            $formattedPartners = $partners->map(function ($partner)
            {
                $technicians = $partner->technicians->map(function ($technician)
                {
                    return [
                        'id' => $technician->id,
                        'name' => $technician->user->name,
                        'email' => $technician->user->email,
                        'phone' => $technician->user->phone,
                        'is_active' => $technician->is_active,
                        'created_at' => $technician->created_at
                    ];
                });

                return [
                    'id' => $partner->id,
                    'company_name' => $partner->company_name,
                    'responsible_name' => $partner->responsible_name,
                    'nif' => $partner->nif,
                    'email' => $partner->user->email,
                    'phone' => $partner->user->phone,
                    'address' => $partner->user->address,
                    'is_active' => $partner->is_active,
                    'city' => $partner->city ? $partner->city->name : null,
                    'level' => $partner->user->level,
                    'contract' => [
                        'start_date' => $partner->contract_start_date,
                        'end_date' => $partner->contract_end_date,
                        'is_active' => $partner->contract_start_date && $partner->contract_end_date
                            ? (Carbon::now()->between(Carbon::parse($partner->contract_start_date), Carbon::parse($partner->contract_end_date)))
                            : null
                    ],
                    'registration_date' => $partner->registration_date,
                    'technicians' => $technicians,
                    'technicians_count' => $technicians->count()
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'partners' => $formattedPartners
                ]
            ]);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar parceiros',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter detalhes de uma licença
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLicense(Request $request)
    {
        // Validação dos campos básicos
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'license_id' => 'required|integer'
        ]);

        if ($validator->fails())
        {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verificar credenciais e contrato ativo
        $userData = $this->verifyCredentials($request);

        if (!$userData)
        {
            return response()->json([
                'success' => false,
                'message' => 'Credenciais inválidas ou usuário sem permissão'
            ], 401);
        }

        try
        {
            $licenca = License::with(['company', 'partner', 'technician'])
                ->find($request->license_id);

            if (!$licenca)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Licença não encontrada'
                ], 404);
            }

            // Verificar se o parceiro/técnico tem permissão para esta licença
            $hasPermission = false;

            if ($userData['user']->level >= 3)
            {
                // Admin tem permissão para todas as licenças
                $hasPermission = true;
            }
            else if ($licenca->partner_id == $userData['partner_id'])
            {
                // Parceiro tem permissão para suas próprias licenças
                $hasPermission = true;
            }
            else if ($licenca->technician_id == $userData['technician_id'])
            {
                // Técnico tem permissão para suas próprias licenças
                $hasPermission = true;
            }

            if (!$hasPermission)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Sem permissão para visualizar esta licença'
                ], 403);
            }

            // Formatar os dados da licença
            $formattedLicense = [
                'id' => $licenca->id,
                'hash' => $licenca->hash,
                'tempo' => $licenca->tempo,
                'tipo_licenca' => $licenca->tipo_licenca,
                'modulo' => $licenca->modulo,
                'estado' => $licenca->estado,
                'situacao' => $licenca->situacao,
                'dispositivos_permitidos' => $licenca->dispositivos_permitidos,
                'data_activacao' => $licenca->data_activacao,
                'data_renovacao' => $licenca->data_renovacao,
                'dias_restantes' => Carbon::now()->diffInDays(Carbon::parse($licenca->data_renovacao), false),
                'company' => [
                    'id' => $licenca->company->id,
                    'nome' => $licenca->company->nome,
                    'nif' => $licenca->company->nif,
                    'contacto' => $licenca->company->contacto,
                    'email' => $licenca->company->email,
                    'provincia' => $licenca->company->provincia,
                    'cidade' => $licenca->company->cidade,
                    'endereco' => $licenca->company->endereco
                ],
                'partner' => $licenca->partner ? [
                    'id' => $licenca->partner->id,
                    'company_name' => $licenca->partner->company_name,
                    'responsible_name' => $licenca->partner->responsible_name,
                    'email' => $licenca->partner->user->email
                ] : null,
                'technician' => $licenca->technician ? [
                    'id' => $licenca->technician->id,
                    'name' => $licenca->technician->user->name,
                    'email' => $licenca->technician->user->email
                ] : null,
                'system_info' => [
                    'PC_nome' => $licenca->PC_nome,
                    'sistema_operativo' => $licenca->sistema_operativo,
                    'processador' => $licenca->processador,
                    'hd' => $licenca->hd,
                    'placa' => $licenca->placa
                ],
                'created_at' => $licenca->created_at,
                'updated_at' => $licenca->updated_at
            ];

            return response()->json([
                'success' => true,
                'data' => $formattedLicense
            ]);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar detalhes da licença',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}