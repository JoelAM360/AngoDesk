<?php
// File: app/Http/Controllers/UserController.php
namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view users')->only('index', 'show');
        $this->middleware('permission:create users')->only('create', 'store');
        $this->middleware('permission:edit users')->only('edit', 'update');
        $this->middleware('permission:delete users')->only('destroy');
        $this->middleware('permission:assign roles')->only('editRoles', 'updateRoles');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query()->whereIn('level', ['3', '4']); // Somente usuários regulares (não parceiros)

        // Aplicar filtro de pesquisa, se fornecido
        if ($request->has('search') && $request->search)
        {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm)
            {
                $q->where('name', 'like', $searchTerm)
                ->orWhere('email', 'like', $searchTerm)
                ->orWhere('phone', 'like', $searchTerm);
            });
        }

        // Filtrar por nível se especificado
        if ($request->has('level') && in_array($request->level, ['3', '4']))
        {
            $query->where('level', $request->level);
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

        $query->with('permissions');
        // Ordenar por nome por padrão
        $query->orderBy('name');

        // Paginar os resultados
        $users = $query->paginate(10);

        // Exibir a visualização com os usuários
        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obter todas as permissões disponíveis
        $permissions = Permission::orderBy('name')->get();

        #dd($permissions);
        // Definir categorias de permissões
        $categories = [
            'Usuários' => ['assign roles', 'create users', 'edit users', 'delete users', 'change user status', 'view users'],
            'Parceiros' => ['assign partnership', 'create partners', 'edit partners', 'delete partners', 'change partner level', 'view partners', 'notify partners', 'revoke partnership'],
            'Saldo' => ['view balance', 'create balance', 'approve balance'],
            'Técnicos' => ['create technicians', 'edit technicians', 'delete technicians', 'view technicians', 'block technicians'],
            'Licenças' => ['issue licenses', 'renew licenses', 'block licenses', 'view licenses', 'view license status', 'view license reports'],
            'Sistema' => ['manage system', 'view system stats', 'view reports', 'notify clients'],
        ];

        // Organizar permissões por categoria
        $groupedPermissions = [];

        foreach ($categories as $category => $permissionNames)
        {
            $groupedPermissions[$category] = [];

            // Encontrar as permissões que pertencem a esta categoria
            foreach ($permissions as $permission)
            {
                if (in_array($permission->name, $permissionNames))
                {
                    $groupedPermissions[$category][] = $permission;
                }
            }
        }

        // Permissões que não se encaixam em nenhuma categoria
        $uncategorizedPermissions = [];
        foreach ($permissions as $permission)
        {
            $categorized = false;
            foreach ($categories as $permissionNames)
            {
                if (in_array($permission->name, $permissionNames))
                {
                    $categorized = true;
                    break;
                }
            }

            if (!$categorized)
            {
                $uncategorizedPermissions[] = $permission;
            }
        }

        // Se houver permissões não categorizadas, adicione-as em uma categoria "Outras"
        if (!empty($uncategorizedPermissions))
        {
            $groupedPermissions['Outras'] = $uncategorizedPermissions;
        }

        return view('user.create', compact('permissions', 'groupedPermissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        #dd($request->all());
        $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'birth_date' => 'nullable|date|before:today',
        'nationality' => 'nullable|string|max:100',
        'city' => 'nullable|string|max:100',
        'neighborhood' => 'nullable|string|max:100',
        'house_number' => 'nullable|string|max:20',
        'province' => 'nullable|string|max:100',
        'gender' => 'nullable|in:M,F,O',
        'password' => 'required|string|min:8|confirmed',
        'level' => 'required|in:3,4',
        ], [
        'level.required' => 'O nível do usuário é obrigatório.',
        'level.in' => 'O nível do usuário deve ser 3 ou 4.',
        ]);

        if ($validator->fails())
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try
        {
            DB::beginTransaction();

            $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
             'phone' => $request->phone,
             'address' => $request->address,
             'birth_date' => $request->birth_date,
             'nationality' => $request->nationality,
             'city' => $request->city,
             'neighborhood' => $request->neighborhood,
             'house_number' => $request->house_number,
             'province' => $request->province,
             'gender' => $request->gender,
             'password' => Hash::make($request->password),
             'level' => $request->level,
             'active' => true,
             ]);

            if ($request->has('permissions'))
            {
                $admin->permissions()->sync($request->permissions);
            }

            /*// $admin->roles()->attach($role);

             // Atribuir permissões selecionadas à role
             if (Auth::user()->hasPermission('assign roles') && $request->has('permissions'))
             {
                   
              }*/


            DB::commit();

            return redirect()->route('users.index')->with('success', 'Usuário cadastrado com sucesso!');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao cadastrar usuário: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return view('user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::with('permissions')->findOrFail($id);

        // Verificar se é um usuário regular (nível 3 ou 4)
        if (!in_array($user->level, ['3', '4']))
        {
            return redirect()->route('users.index')
            ->with('error', 'Este usuário é um parceiro e deve ser editado na seção de parceiros.');
        }

        // Obter todas as permissões disponíveis
        $permissions = Permission::orderBy('name')->get();

        // Obter as permissões atuais do usuário através das roles
        $userPermissions = $user->permissions->pluck('id')->toArray() ?? [];

        #dd($userPermissions );

        // Definir categorias de permissões
        $categories = [
            'Usuários' => ['assign roles', 'create users', 'edit users', 'delete users', 'change user status', 'view users'],
            'Parceiros' => ['assign partnership', 'create partners', 'edit partners', 'delete partners', 'change partner level', 'view partners', 'notify partners', 'revoke partnership'],
            'Saldo' => ['view balance', 'create balance', 'approve balance'],
            'Técnicos' => ['create technicians', 'edit technicians', 'delete technicians', 'view technicians', 'block technicians'],
            'Licenças' => ['issue licenses', 'renew licenses', 'block licenses', 'view licenses', 'view license status', 'view license reports'],
            'Sistema' => ['manage system', 'view system stats', 'view reports', 'notify clients'],
        ];

        // Organizar permissões por categoria
        $groupedPermissions = [];
   
        foreach ($categories as $category => $permissionNames)
        {
            $groupedPermissions[$category] = [];

            // Encontrar as permissões que pertencem a esta categoria
            foreach ($permissions as $permission)
            {
                if (in_array($permission->name, $permissionNames))
                {
                    $groupedPermissions[$category][] = $permission;
                }
            }
        }
        
        // Permissões que não se encaixam em nenhuma categoria
        $uncategorizedPermissions = [];
        foreach ($permissions as $permission)
        {
            $categorized = false;
            foreach ($categories as $permissionNames)
            {
                if (in_array($permission->name, $permissionNames))
                {
                    $categorized = true;
                    break;
                }
            }

            if (!$categorized)
            {
                $uncategorizedPermissions[] = $permission;
            }
        }

        // Se houver permissões não categorizadas, adicione-as em uma categoria "Outras"
        if (!empty($uncategorizedPermissions))
        {
            $groupedPermissions['Outras'] = $uncategorizedPermissions;
        }

        return view('user.edit', compact('user', 'permissions', 'groupedPermissions', 'userPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Verificar se é um usuário regular (nível 3 ou 4)
        if (!in_array($user->level, ['3', '4']))
        {
            return redirect()->route('users.index')
                ->with('error', 'Este usuário é um parceiro e deve ser editado na seção de parceiros.');
        }

        // Verificar se o usuário atual tem permissão para editar este nível de usuário
        $currentUser = auth()->user();
        // Apenas gestor do sistema (nível 4) pode editar outros gestores do sistema
   
        if ($currentUser->level != '4')
        {
            return redirect()->back()
                ->with('error', 'Apenas gestores do sistema podem designar o nível 4 a outros usuários.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date|before:today',
            'nationality' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'house_number' => 'nullable|string|max:20',
            'province' => 'nullable|string|max:100',
            'gender' => 'nullable|in:M,F,O',
            'password' => 'nullable|string|min:8|confirmed',
            'level' => 'required|in:3,4',
        ]);

        if ($validator->fails())
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try
        {
            DB::beginTransaction();

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'birth_date' => $request->birth_date,
                'nationality' => $request->nationality,
                'city' => $request->city,
                'neighborhood' => $request->neighborhood,
                'house_number' => $request->house_number,
                'province' => $request->province,
                'gender' => $request->gender,
                'level' => $request->level,
                'active' => $request->has('active'),
            ];

            if ($request->filled('password'))
            {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);


            // Atualizar as roles do usuário, removendo as antigas e adicionando a nova
            if ($request->has('permissions'))
            {
                #dd($request->permissions);
                $user->permissions()->sync($request->permissions); // Remove as antigas e adiciona apenas a nova                
            }

            DB::commit();

            return redirect()->route('users.index')->with('success', 'Dados atualizados com sucesso!');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao atualizar dados: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try
        {
            $user = User::findOrFail($id);

            // Verificar se é um usuário regular (nível 3 ou 4)
            if (!in_array($user->level, ['3', '4']))
            {
                return redirect()->route('users.index')
                ->with('error', 'Este usuário é um parceiro e deve ser excluído na seção de parceiros.');
            }

            $user->delete();

            return redirect()
            ->route('users.index')
            ->with('success', 'Usuário excluído com sucesso!');
        }
        catch (\Exception $e)
        {
            return redirect()
            ->back()
            ->with('error', 'Ocorreu um erro ao excluir o usuário: ' . $e->getMessage());
        }
    }

    /**
     * Toggle the active status of the user.
     */
    public function toggleStatus($id)
    {
        try
        {
            $user = User::findOrFail($id);

            // Verificar se é um usuário regular (nível 3 ou 4)
            if (!in_array($user->level, ['3', '4']))
            {
                return redirect()->route('users.index')
                ->with('error', 'Este usuário é um parceiro e deve ser gerenciado na seção de parceiros.');
            }

            $user->active = !$user->active;
            $user->save();

            $statusText = $user->active ? 'ativado' : 'desativado';

            return redirect()
            ->back()
            ->with('success', "Usuário {$statusText} com sucesso!");

        }
        catch (\Exception $e)
        {
            return redirect()
            ->back()
            ->with('error', 'Ocorreu um erro ao alterar o status do usuário: ' . $e->getMessage());
        }
    }
}