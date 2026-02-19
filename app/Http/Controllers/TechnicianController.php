<?php
// File: app/Http/Controllers/TechnicianController.php
namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class TechnicianController extends Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {

        /* $this->middleware('permission:view technicians')->only('index', 'show');
         $this->middleware('permission:create technicians')->only('create', 'store');
         $this->middleware('permission:edit technicians')->only('edit', 'update');
         $this->middleware('permission:delete technicians')->only('destroy');
         $this->middleware('permission:block technicians')->only('toggleStatus');*/
    }

    /**
     * Display a listing of the technicians.
     */
    public function index(Request $request)
    {
        $query = Technician::query()->with(['user', 'partner']);

        // Filtrar por parceiro se o usuário atual for um parceiro
        $currentUser = auth()->user();
        if ($currentUser->isPartner())
        {
            $partner = $currentUser->partner;
            if ($partner)
            {
                $query->where('partner_id', $partner->id);
            }
        }

        // Aplicar filtro de pesquisa, se fornecido
        if ($request->has('search') && $request->search)
        {
            $searchTerm = '%' . $request->search . '%';
            $query->whereHas('user', function ($q) use ($searchTerm)
            {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm)
                  ->orWhere('phone', 'like', $searchTerm);
            })->orWhere('bi', 'like', $searchTerm);
        }

        // Filtrar por parceiro se especificado e o usuário tiver permissão
        if ($request->has('partner_id') && $request->partner_id &&
         ($currentUser->isSystemManager() || $currentUser->isPartnerManager()))
        {
            $query->where('partner_id', $request->partner_id);
        }

        // Filtrar por status se especificado
        if ($request->has('status'))
        {
            if ($request->status === 'active')
            {
                $query->where('active', true);
            }
            elseif ($request->status === 'inactive')
            {
                $query->where('active', false);
            }
        }

        // Ordenar por nome do usuário por padrão
        $query->join('users', 'technicians.user_id', '=', 'users.id')
              ->orderBy('users.name')
              ->select('technicians.*');

        // Paginar os resultados
        $technicians = $query->paginate(10);

        // Obter parceiros para o filtro (se o usuário tiver permissão)
        $partners = [];
 
        return view('technician.index', compact('technicians', 'partners'));
    }

    /**
     * Show the form for creating a new technician.
     */
    public function create()
    {
        $currentUser = auth()->user();

        // Se o usuário for um parceiro, selecionar automaticamente o seu parceiro
        $partners = [];
        $selectedPartnerId = null;

        if ($currentUser->isPartner())
        {
            $partner = $currentUser->partner;
            if ($partner)
            {
                $partners = [$partner];
                $selectedPartnerId = $partner->id;
            }
        } /*elseif ($currentUser->isSystemManager() || $currentUser->isPartnerManager()) {
           // Administradores e gerentes de parceiros podem selecionar qualquer parceiro
           $partners = Partner::where('active', true)->orderBy('name')->get();
       }*/

        return view('technician.create', compact('partners', 'selectedPartnerId'));
    }

    /**
     * Store a newly created technician in storage.
     */
    public function store(Request $request)
    {
        $currentUser = auth()->user();

        // Validação básica para todos os usuários
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'bi' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails())
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $partner = auth()->user()->load('partner')->partner;
        try
        {
            DB::beginTransaction();

            // Criar o usuário com nível de técnico (1)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'level' => '2',
                'active' => true,
            ]);

            // Definir permissões com base no nível
            $permissions = ['view licenses', 'issue licenses', 'view license status','view license reports',];

            // Buscar IDs das permissões no banco
            $permissionIds = Permission::whereIn('name', $permissions)->pluck('id');

            // Atribuir as permissões ao usuário
            $user->permissions()->sync($permissionIds);

            // Criar o técnico
            Technician::create([
                'user_id' => $user->id,
                'partner_id' => $partner->id,
                'bi' => $request->bi,
                'active' => true,
            ]);

            DB::commit();

            return redirect()->route('technicians.index')->with('success', 'Técnico cadastrado com sucesso!');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao cadastrar técnico: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified technician.
     */
    public function show($id)
    {
        $technician = Technician::with(['user', 'partner'])->findOrFail($id);

        // Verificar se o usuário atual tem acesso a este técnico
        $currentUser = auth()->user();
        if ($currentUser->isPartner() && $technician->partner_id != $currentUser->partner->id)
        {
            return redirect()->route('technicians.index')->with('error', 'Acesso negado a este técnico.');
        }

        // Recuperar licenças emitidas pelo técnico (se implementado)
        // $licenses = License::where('technician_id', $id)->get();

        return view('technician.show', compact('technician'));
    }

    /**
     * Show the form for editing the specified technician.
     */
    public function edit($id)
    {
        $technician = Technician::with(['user', 'partner'])->findOrFail($id);

        // Verificar se o usuário atual tem acesso a este técnico
        $currentUser = auth()->user();
        /*if ($currentUser->isPartner() && $technician->partner_id != $currentUser->partner->id) {
            return redirect()->route('technicians.index')->with('error', 'Acesso negado a este técnico.');
        }*/

        // Obter lista de parceiros (para admins e gerentes)
        $partners = [];
        /*if ($currentUser->isSystemManager() || $currentUser->isPartnerManager()) {
            $partners = Partner::where('active', true)->orderBy('name')->get();
        }*/

        return view('technician.edit', compact('technician', 'partners'));
    }

    /**
     * Update the specified technician in storage.
     */
    public function update(Request $request, $id)
    {
        $technician = Technician::with('user')->findOrFail($id);

        // Verificar se o usuário atual tem acesso a este técnico
        $currentUser = auth()->user();
        /*if ($currentUser->isPartner() && $technician->partner_id != $currentUser->partner->id) {
            return redirect()->route('technicians.index')->with('error', 'Acesso negado a este técnico.');
        }*/

        // Validação básica para todos os usuários
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $technician->user_id,
            'phone' => 'nullable|string|max:20',
            'bi' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        $partner = auth()->user()->load('partner')->partner;
        // Regras adicionais para administradores e gerentes
        /*if ($currentUser->isSystemManager() || $currentUser->isPartnerManager()) {
            $rules['partner_id'] = 'nullable|exists:partners,id';
            $rules['active'] = 'required|boolean';
        }*/

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails())
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try
        {
            DB::beginTransaction();

            // Atualizar o usuário
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            // Atualizar senha apenas se fornecida
            if ($request->filled('password'))
            {
                $userData['password'] = Hash::make($request->password);
            }

            $technician->user->update($userData);

            // Atualizar o técnico
            $technicianData = [
                'bi' => $request->bi,
            ];

            // Atualizar parceiro e status apenas se o usuário for admin ou gerente
            /*if ($currentUser->isSystemManager() || $currentUser->isPartnerManager()) {
                $technicianData['partner_id'] = $request->partner_id;
                #$technicianData['active'] = $request->active;
            }*/
            $technicianData['active'] = $request->active;
            $technicianData['active'] = $partner->id;

            $technician->update($technicianData);

            DB::commit();

            return redirect()->route('technicians.index')->with('success', 'Técnico atualizado com sucesso!');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar técnico: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified technician from storage.
     */
    public function destroy($id)
    {
        try
        {
            $technician = Technician::with('user')->findOrFail($id);

            // Verificar se o usuário atual tem acesso a este técnico
            $currentUser = auth()->user();
            if ($currentUser->isPartner() && $technician->partner_id != $currentUser->partner->id)
            {
                return redirect()->route('technicians.index')->with('error', 'Acesso negado a este técnico.');
            }

            // Iniciar uma transação para garantir que ambos os registros sejam excluídos
            DB::beginTransaction();

            // Salvar o ID do usuário antes de excluir o técnico
            $userId = $technician->user_id;

            // Excluir o técnico
            $technician->delete();

            // Excluir o usuário associado
            User::destroy($userId);

            DB::commit();

            return redirect()->route('technicians.index')->with('success', 'Técnico excluído com sucesso!');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao excluir o técnico: ' . $e->getMessage());
        }
    }

    /**
     * Toggle the active status of the technician.
     */
    public function toggleStatus($id)
    {
        try
        {
            $technician = Technician::findOrFail($id);

            // Verificar se o usuário atual tem acesso a este técnico
            $currentUser = auth()->user();
            /*if ($currentUser->isPartner() && $technician->partner_id != $currentUser->partner->id) {
                return redirect()->route('technicians.index')->with('error', 'Acesso negado a este técnico.');
            }*/

            // Verificar se o usuário tem permissão para bloquear técnicos
            /* if (!$currentUser->hasPermission('block technicians')) {
                 return redirect()->route('technicians.index')->with('error', 'Você não tem permissão para alterar o status de técnicos.');
             }*/

            $technician->active = !$technician->active;
            $technician->save();

            // Atualizar também o status do usuário associado
            $technician->user->active = $technician->active;
            $technician->user->save();

            $statusText = $technician->active ? 'ativado' : 'desativado';

            return redirect()->back()->with('success', "Técnico {$statusText} com sucesso!");
        }
        catch (\Exception $e)
        {
            return redirect()->back()->with('error', 'Ocorreu um erro ao alterar o status do técnico: ' . $e->getMessage());
        }
    }
}