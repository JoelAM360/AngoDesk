<?php
// File: app/Http/Controllers/PartnerController.php
namespace App\Http\Controllers;

use App\Http\Requests\Partners\PartnersRequestStore;
use App\Http\Requests\Partners\PartnersRequestUpdate;
use App\Models\Partner;
use App\Models\License;
use App\Models\PartnerBalanceTransaction;
use App\Models\Permission;
use App\Models\User;
use App\Models\Proveniencia;
use App\Models\Seller;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PartnerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view partners')->only('index', 'show');
        $this->middleware('permission:create partners')->only('create', 'store');
        $this->middleware('permission:edit partners')->only('edit', 'update');
        $this->middleware('permission:delete partners')->only('destroy');
        $this->middleware('permission:assign partnership')->only('assignPartnership', 'updatePartnership');
        $this->middleware('permission:revoke partnership')->only('revokePartnership');
        $this->middleware('permission:change partner level')->only('changeLevel');
        $this->middleware('permission:block partners')->only('toggleStatus');
    }

    
    /**
     * Display a listing of the partner.
     */
    public function index()
    {
        $query = Partner::query()->with(['user', 'city', 'seller', 'proveniencia']);
        $partnersAtcive = $query->where('is_active', true)->get();
        $partnersInactive = $query->where('is_active', false)->get();
        $partnersCount = Partner::count();
        $licencasDeHoje = License::whereDate('data_activacao', today())
                            ->whereNotNull('partner_id')
                            ->where('situacao', '!=', "Teste")
                            ->get();

        $licencasTotal = License::whereNotNull('partner_id')
                            ->where('situacao', '!=', "Teste")
                            ->get();

        return view('partner.index', compact(
            'partnersAtcive',
            'partnersInactive',
            'partnersCount',
            'licencasDeHoje',
            'licencasTotal'
        ));
    }

    public function indexParceria(Request $request)
    {
        $query = Partner::query()->with(['user', 'city', 'seller', 'proveniencia']);
        $partnersAtcive = $query->where('is_active', true)->get();
        $partnersInactive = $query->where('is_active', false)->get();
        $partnersCount = Partner::count();
        $licencasDeHoje = License::whereDate('data_activacao', today())
                            ->whereNotNull('partner_id')
                            ->where('situacao', '!=', "Teste")
                            ->get();

        $licencasTotal = License::whereNotNull('partner_id')
                            ->where('situacao', '!=', "Teste")
                            ->get();

        return view('partner.index_parceria', compact(
          #  'partners', 
            'partnersAtcive',
            'partnersInactive',
            'partnersCount',
            'licencasDeHoje',
            'licencasTotal'
        ));
    }

    private function getLicencasDeHoje()
    {

        // Início e fim do dia de hoje
        $inicioHoje = date('Y-m-d 00:00:00');
        $fimHoje = date('Y-m-d 23:59:59');

        $query = License::whereBetween('data_activacao', [$inicioHoje, $fimHoje])
            ->whereNotNull('partner_id')->get();
        return $query->get();
    }

    /**
     * Show the form for creating a new partner.
     */
    public function create()
    {
        $sellers = Seller::all();
        $cities = City::orderBy('name')->get();
        $proveniencias = Proveniencia::all();
        return view('partner.create', compact('cities', 'sellers', 'proveniencias'));
    }

    /**
     * Store a newly created partner in storage.
     */
    public function store(PartnersRequestStore $request)
    {
        // Validação dos dados recebidos do formulário
        #$validator = $request->validated();

        try {
            // Usar transação para garantir que ambos user e partner sejam criados ou nenhum
            DB::beginTransaction();
            
            // Primeiro, criar o usuário
            $user = User::create([
                'name' => $request->responsible_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'birth_date' => $request->birth_date,
                'nationality' => $request->nationality,
                'city' => $request->city_id ? City::find($request->city_id)->name : null,
                'neighborhood' => $request->neighborhood,
                'house_number' => $request->house_number,
                'province' => $request->province,
                'gender' => $request->gender,
                'password' => Hash::make($request->password),
                'level' => $request->level,
                'active' => true,
            ]);

            
            // Processar o upload do logo, se enviado
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('partners/logos', 'public');
            }
            
            // Definir data de registro como hoje, se não fornecida
            $registrationDate = $request->registration_date ?? now();

            $valor = $request->balance_bonus;
            $valorPrice = $request->price;

            // removendo tudo que não é número, ponto ou vírgula
            $valor = trim($valor);
            $valorPrice = trim($valorPrice);

            // 1) remover separadores de milhar (.)
            $valor = str_replace('.', '', $valor);
            $valorPrice = str_replace('.', '', $valorPrice);

            // 2) trocar vírgula por ponto
            $valor = str_replace(',', '.', $valor);
            $valorPrice = str_replace(',', '.', $valorPrice);

            $request->merge([
                'balance_bonus' => $valor,
                'price' => $valorPrice
            ]);

            // Determinar período do saldo de bónus
            if ($request->balance_free || $request->balance_bonus)
            {
                $balance_free_start_date = now();
                $balance_free_end_date = $balance_free_start_date->copy()->addMonth();
            }


            // Criar o parceiro vinculado ao usuário
            $partner = Partner::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'responsible_name' => $request->responsible_name,
                'nif' => $request->nif,
                'logo' => $logoPath,
                'registration_date' => $registrationDate,
                'city_id' => $request->city_id,
                'contract_start_date' => $request->contract_start_date,
                'contract_end_date' => $request->contract_end_date,
                'balance_free' => $request->balance_free,
                'seller_id' => $request->seller_id ?? null,
                'phone_company' => $request->phone_company ?? null,
                'balance_bonus' => $request->balance_bonus ?? 0,
                'types_of_service' => $request->types_of_service,
                'contract_details' => $request->contract_details,
                'price' => $request->price ?? 0,
                'balance_free_start_date' =>$balance_free_end_date ?? null,
                'balance_free_end_date' => $balance_free_end_date ?? null
            ]);

            // Definir permissões com base no nível
            $permissions = [];

            if ($request->level == 1)
            {
                $permissions = [
                    'view partners',
                    'revoke partnership',
                    'view partner stats',
                    'view technicians',
                    'create technicians',
                    'edit technicians',
                    'delete technicians',
                    'block technicians',
                    'view licenses',
                    'issue licenses',
                    'renew licenses',
                    'block licenses',
                    'view license status',
                    'view license reports',
                ];
            }
            elseif ($request->level == 2)
            {
                $permissions = [
                    'view partners',
                    'revoke partnership',
                    'view partner stats',
                    'view licenses',
                    'issue licenses',
                    'renew licenses',
                    'block licenses',
                    'view license status',
                    'view license reports',
                ];
            }

            // Buscar IDs das permissões no banco
            $permissionIds = Permission::whereIn('name', $permissions)->pluck('id');

            // Atribuir as permissões ao usuário
            $user->permissions()->sync($permissionIds);


            DB::commit();

            return redirect()
                ->route('partners.index')
                ->with('success', 'Parceiro cadastrado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Ocorreu um erro ao cadastrar o parceiro: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified partner.
     */
    public function show(Partner $partner)
    {
        $partner->load(['user', 'city', 'seller']);
        return view('partner.show', compact('partner'));
    }

    /**
     * Show the form for editing the specified partner.
     */
    public function edit(Partner $partner)
    {
        $partner->load('user', 'seller');
        $cities = City::orderBy('name')->get();
        $sellers = Seller::all();
        $proveniencias = Proveniencia::all();
        return view('partner.edit', compact('partner', 'cities', 'sellers', 'proveniencias'));
    }
    
    public function historyLicenses($partner) {
        $partner = Partner::findOrFail($partner);
        $licencas = License::with('company')->where('partner_id', $partner->id)->paginate();

        return view('partner.history_licenses', compact('partner', 'licencas'));
    }

    /**
     * Update the specified partner in storage.
     */
    public function update(PartnersRequestUpdate $request, Partner $partner)
    {
        try {
            DB::beginTransaction();

            // Atualizar dados do usuário
            $userData = [
                'name' => $request->responsible_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'birth_date' => $request->birth_date,
                'nationality' => $request->nationality,
                'city' => $request->city_id ? City::find($request->city_id)->name : null,
                'neighborhood' => $request->neighborhood,
                'house_number' => $request->house_number,
                'province' => $request->province,
                'gender' => $request->gender,
                'level' => $request->level,
                'active' => $request->has('active'),
            ];
            
            // Atualizar senha apenas se fornecida
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            
            $partner->user->update($userData);
            
            // Processar o upload do logo, se enviado
            if ($request->hasFile('logo')) {
                // Excluir logo anterior, se existir
                if ($partner->logo) {
                    Storage::disk('public')->delete($partner->logo);
                }
                
                $logoPath = $request->file('logo')->store('partners/logos', 'public');
                $partner->logo = $logoPath;
            }
            
            // Remover logo se checkbox for marcada
            if ($request->has('remove_logo') && $partner->logo) {
                Storage::disk('public')->delete($partner->logo);
                $partner->logo = null;
            }
            
            $valorPrice = $request->price;

            // removendo tudo que não é número, ponto ou vírgula
            $valorPrice = trim($valorPrice);

            // 1) remover separadores de milhar (.)
            $valorPrice = str_replace('.', '', $valorPrice);

            // 2) trocar vírgula por ponto
            $valorPrice = str_replace(',', '.', $valorPrice);

            $request->merge([
                'price' => $valorPrice
            ]);
            
            // Atualizar dados do parceiro
            $partner->update([
                'company_name' => $request->company_name,
                'responsible_name' => $request->responsible_name,
                'nif' => $request->nif,
                'registration_date' => $request->registration_date,
                'city_id' => $request->city_id,
                'contract_start_date' => $request->contract_start_date,
                'contract_end_date' => $request->contract_end_date,
                'seller_id' => $request->seller_id ?? null,
                'phone_company' => $request->phone_company ?? null,
                'types_of_service' => $request->types_of_service,
                'contract_details' => $request->contract_details,
                'proveniencia_id' => $request->proveniencia_id,
                'price' => $request->price ?? 0
            ]);

            DB::commit();

            return redirect()
                ->route('partners.index')
                ->with('success', 'Parceiro atualizado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Ocorreu um erro ao atualizar o parceiro: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified partner from storage.
     */
    public function destroy(Partner $partner)
    {
        try {
            DB::beginTransaction();
            
            // Excluir o logo, se existir
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            
            // Ao excluir o parceiro, o usuário também será excluído devido à restrição de chave estrangeira (onDelete('cascade'))
            $partner->delete();
            
            DB::commit();
            
            return redirect()
                ->route('partners.index')
                ->with('success', 'Parceiro excluído com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', 'Ocorreu um erro ao excluir o parceiro: ' . $e->getMessage());
        }
    }

    /**
     * Alterna o status de ativação do parceiro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Partner  $partner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Request $request, Partner $partner)
    {
        // Validar o motivo quando estiver desativando um parceiro
        if ($partner->is_active)
        {
            $request->validate([
                'status_reason' => 'required|string|max:255',
            ], [
                'status_reason.required' => 'É necessário fornecer um motivo para desativar o parceiro.'
            ]);
        }


        // Alternar o status
        $partner->is_active = !$partner->is_active;


        // Armazenar o motivo para desativação ou limpar se estiver ativando
        if (!$partner->is_active)
        {
            $partner->status_reason = $request->status_reason;
        }
        else
        {
            $partner->status_reason = null;
        }

        $partner->save();

        // Notificação ao admin
        $statusMessage = $partner->is_active
            ? "Parceiro {$partner->company_name} ativado com sucesso."
            : "Parceiro {$partner->company_name} desativado com sucesso.";

        #dd($statusMessage);
        return redirect()->route('partners.index')
            ->with('success', $statusMessage);
    }

    /**
     * Exibe o perfil do parceiro.
     *
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        $partner = auth()->user()->partner;
        return view('partner.profile', compact('partner'));
    }

    /**
     * Atualiza o perfil do parceiro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $partner = auth()->user()->partner;

        $request->validate([
            'company_name' => 'required|string|max:255',
            'responsible_name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'city_id' => 'required|exists:cities,id',
        ]);

        $partner->fill($request->only([
            'company_name',
            'responsible_name',
            'city_id',
        ]));

        // Processar o upload do logo, se houver
        if ($request->hasFile('logo') && $request->file('logo')->isValid())
        {
            $logoPath = $request->file('logo')->store('partner-logos', 'public');
            $partner->logo = $logoPath;
        }

        $partner->save();

        return redirect()->route('partner.profile')
            ->with('success', 'Perfil atualizado com sucesso.');
    }

    /**
     * Altera o nível do parceiro.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Partner  $partner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function changeLevel(Request $request, Partner $partner)
    {
        $request->validate([
            'level' => 'required|in:1,2',
        ]);

        $partner->user->level = $request->level;
        $partner->user->save();

        return redirect()->route('partners.index')
            ->with('success', 'Nível do parceiro atualizado com sucesso.');
    }

    /**
     * Estende o contrato do parceiro.
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Partner  $partner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function extendContract(Request $request, Partner $partner)
    {
        $request->validate([
            'contract_end_date' => 'required|date',
        ], [
            'contract_end_date.required' => 'Por favor, insira a data para estender o contrato.',
            'contract_end_date.date' => 'Data inválida.',
        ]);

        // Validação adicional manual
        if ($request->contract_end_date <= $partner->contract_end_date)
        {
            return back()->withErrors([
                'contract_end_date' => 'A nova data deve ser maior que a data atual do contrato (' . $partner->contract_end_date->format('d/m/Y') . ').'
            ])->withInput();
        }

        $partner->contract_end_date = $request->contract_end_date;
        $partner->save();

        return redirect()->route('indexParceria')
            ->with('success', 'Contrato do parceiro estendido com sucesso.');
    }
    

    public function saldoFree(Request $request, Partner $partner)
    {
        $request->validate([
        'valor' => 'required|numeric|min:0',
        'type' => 'required|in:add,subtract,update',
        'description' => 'nullable'
        ], [
        'valor.required' => 'Por favor, insira o valor a ser depositado.',
        'valor.numeric' => 'O valor deve ser um número válido.',
        'type.required' => 'Por favor, selecione o tipo de operação.',
        'type.in' => 'O tipo de operação selecionado é inválido.',
        ]);

        $valor = $request->valor;
        $balanceBefore = $partner->balance_bonus;
        // removendo tudo que não é número, ponto ou vírgula
        $valor = trim($valor);

        // 1) remover separadores de milhar (.)
        $valor = str_replace('.', '', $valor);

        // 2) trocar vírgula por ponto
        $valor = str_replace(',', '.', $valor);

        $request->merge([
            'valor' => $valor
        ]);


        $partner->balance_free_start_date = now();
        $partner->balance_free_end_date = $partner->balance_free_start_date->copy()->addMonth();

        if ($request->type == 'add')
        {
            $partner->balance_bonus += $request->valor;
        }
        elseif ($request->type == 'subtract')
        {
            $partner->balance_bonus -= $request->valor;
        }
        elseif ($request->type == 'update')
        {
            $partner->balance_bonus = $request->valor;
        }

        if ($partner->save())
        {
            PartnerBalanceTransaction::create([
                'partner_id' => $partner->id,
                'type' => 'adjustment',
                'amount' => $request->valor,
                'balance_before' => $balanceBefore,
                'balance_after' => $partner->balance_bonus,
                'description' => $request->description ?? 'Ajuste de saldo bónus',
                'recharge_id' => null,
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()->back()
            ->with('success', "Saldo Bonús de <strong>$request->valor</strong> Editado com sucesso.");
    }

    public function saldoStoreFree(Request $request, Partner $partner)
    {
        $request->validate([
        'valor' => 'required|numeric|min:0',
        ], [
        'valor.required' => 'Por favor, insira o valor a ser depositado.',
        'valor.numeric' => 'O valor deve ser um número válido.',
        'valor.min' => 'O valor deve ser pelo menos 0.00.',
        ]);

        $valor = $request->valor;

        // removendo tudo que não é número, ponto ou vírgula
        $valor = trim($valor);

        // 1) remover separadores de milhar (.)
        $valor = str_replace('.', '', $valor);

        // 2) trocar vírgula por ponto
        $valor = str_replace(',', '.', $valor);

        $request->merge([
            'valor' => $valor
        ]);

        $balanceBefore = $partner->balance;
        $partner->balance_free_start_date = now();
        $partner->balance_free_end_date = $partner->balance_free_start_date->copy()->addMonth();
        $partner->balance_bonus += $request->valor;

        if($partner->save()) {
            PartnerBalanceTransaction::create([
                'partner_id' => $partner->id,
                'type' => 'bonus',
                'amount' => $request->valor,
                'balance_before' => $balanceBefore,
                'balance_after' => $partner->balance_bonus,
                'description' => 'Despósito de saldo bónus',
                'recharge_id' => null,
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()->route('indexParceria')
            ->with('success', "Saldo de <strong>$request->valor</strong> Despositado com sucesso.");
    }


    public function saldo(Request $request, Partner $partner)
    {
        $request->validate([
        'valor' => 'required|numeric|min:0',
        'type' => 'required|in:add,subtract,update',
        'description' => 'nullable'
        ], [
        'valor.required' => 'Por favor, insira o valor a ser depositado.',
        'valor.numeric' => 'O valor deve ser um número válido.',
        'valor.min' => 'O valor deve ser pelo menos 0.00.',
        'type.required' => 'Por favor, selecione o tipo de operação.',
        'type.in' => 'O tipo de operação selecionado é inválido.',
        ]);

        $valor = $request->valor;

        // removendo tudo que não é número, ponto ou vírgula
        $valor = trim($valor);

        // 1) remover separadores de milhar (.)
        $valor = str_replace('.', '', $valor);

        // 2) trocar vírgula por ponto
        $valor = str_replace(',', '.', $valor);

        $request->merge([
            'valor' => $valor
        ]);

        $balanceBefore = $partner->balance;
        $rechargeId = null; // Pode ser nulo se não for uma recarga
        $createdBy = auth()->id();

        if ($request->type == 'add')
        {
            $partner->balance += $request->valor;
        }
        elseif ($request->type == 'subtract')
        {
            $partner->balance -= $request->valor;
        }
        elseif ($request->type == 'update')
        {
            $partner->balance = $request->valor;
        }

        $balanceAfter = $partner->balance;
       
        //
        if($partner->save()) {
            PartnerBalanceTransaction::create([
                'partner_id' => $partner->id,
                'type' => 'adjustment',
                'amount' => $request->valor,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $request->description ?? 'Ajuste de saldo normal',
                'recharge_id' => $rechargeId,
                'created_by' => $createdBy,
            ]);
        }

        return redirect()->back()
            ->with('success', "Saldo de <strong>$request->valor</strong> Despositado com sucesso.");
    }


    public function saldoIA(Request $request, Partner $partner)
    {
        $request->validate([
        'valor' => 'required|numeric|min:0',
        ], [
        'valor.required' => 'Por favor, insira o valor a ser depositado.',
        'valor.numeric' => 'O valor deve ser um número válido.',
        'valor.min' => 'O valor deve ser pelo menos 0.00.',
        ]);

        $valor = $request->valor;

        // removendo tudo que não é número, ponto ou vírgula
        $valor = trim($valor);

        // 1) remover separadores de milhar (.)
        $valor = str_replace('.', '', $valor);

        // 2) trocar vírgula por ponto
        $valor = str_replace(',', '.', $valor);

        $request->merge([
            'valor' => $valor
        ]);

        $partner->balance_free = $request->valor;
        $partner->save();

        return redirect()->back()
            ->with('success', "Saldo de <strong>$request->valor</strong> Despositado com sucesso.");
    }


}