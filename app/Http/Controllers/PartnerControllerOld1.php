<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\User;
use App\Services\PartnerService;
use App\Repositories\PartnerRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PartnerControllerOld1 extends Controller
{
    protected $partnerService;
    protected $partnerRepository;
    protected $userRepository;

    /**
     * Create a new controller instance.
     *
     * @param PartnerService $partnerService
     * @param PartnerRepository $partnerRepository
     * @param UserRepository $userRepository
     */
    public function __construct(
        PartnerService $partnerService,
        PartnerRepository $partnerRepository,
        UserRepository $userRepository
    ) {
        $this->partnerService = $partnerService;
        $this->partnerRepository = $partnerRepository;
        $this->userRepository = $userRepository;
        $this->middleware('auth');
        $this->middleware('admin')->except(['dashboard', 'profile', 'updateProfile']);
    }

    /**
     * Display a listing of the partners.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $partners = $this->partnerRepository->getAll();
        return view('partners.index', compact('partners'));
    }

    /**
     * Show the form for creating a new partner.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('partners.create');
    }

    /**
     * Store a newly created partner in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the request
        $this->validate($request, [
            // User fields
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'house_number' => 'nullable|string|max:20',
            'province' => 'nullable|string|max:100',
            'gender' => 'nullable|string|in:Male,Female,Other',
            
            // Partner fields
            'company_name' => 'required|string|max:255',
            'responsible_name' => 'required|string|max:255',
            'nif' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'registration_date' => 'nullable|date',
        ]);
        
        try {
            // Separate user and partner data
            $userData = $request->only([
                'name', 'email', 'password', 'phone', 'address', 'birth_date', 
                'nationality', 'city', 'neighborhood', 'house_number', 'province', 'gender'
            ]);
            
            $partnerData = $request->only([
                'company_name', 'responsible_name', 'nif', 'logo', 'registration_date'
            ]);
            
            // Register partner
            $partner = $this->partnerService->registerPartner($userData, $partnerData);
            
            return redirect()->route('partners.show', $partner->id)
                ->with('success', 'Parceiro registrado com sucesso!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao registrar parceiro: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified partner.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $partner = $this->partnerRepository->findById($id);
        
        if (!$partner) {
            return redirect()->route('partners.index')
                ->with('error', 'Parceiro não encontrado.');
        }
        
        // Get license statistics
        $statistics = $this->partnerService->getLicenseStatistics($partner);
        
        // Get recent licenses
        $recentLicenses = $partner->licenses()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('partners.show', compact('partner', 'statistics', 'recentLicenses'));
    }

    /**
     * Show the form for editing the specified partner.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $partner = $this->partnerRepository->findById($id);
        
        if (!$partner) {
            return redirect()->route('partners.index')
                ->with('error', 'Parceiro não encontrado.');
        }
        
        return view('partners.edit', compact('partner'));
    }

    /**
     * Update the specified partner in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $partner = $this->partnerRepository->findById($id);
        
        if (!$partner) {
            return redirect()->route('partners.index')
                ->with('error', 'Parceiro não encontrado.');
        }
        
        // Validate the request
        $this->validate($request, [
            // User fields
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($partner->user_id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'house_number' => 'nullable|string|max:20',
            'province' => 'nullable|string|max:100',
            'gender' => 'nullable|string|in:Male,Female,Other',
            
            // Partner fields
            'company_name' => 'required|string|max:255',
            'responsible_name' => 'required|string|max:255',
            'nif' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'registration_date' => 'nullable|date',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update user
            $userData = $request->only([
                'name', 'email', 'phone', 'address', 'birth_date', 
                'nationality', 'city', 'neighborhood', 'house_number', 'province', 'gender'
            ]);
            
            // Only include password if it's provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->input('password'));
            }
            
            $this->userRepository->update($partner->user_id, $userData);
            
            // Update partner
            $partnerData = $request->only([
                'company_name', 'responsible_name', 'nif', 'registration_date'
            ]);
            
            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $filename = 'partner_' . $partner->id . '_' . time() . '.' . $logo->getClientOriginalExtension();
                
                // Resize and save the logo
                $img = \Image::make($logo->getRealPath())
                    ->fit(300, 300, function ($constraint) {
                        $constraint->upsize();
                    })->encode();
                
                \Storage::disk('public')->put('partners/' . $filename, $img);
                
                $partnerData['logo'] = 'partners/' . $filename;
                
                // Delete old logo if exists
                if ($partner->logo) {
                    \Storage::disk('public')->delete($partner->logo);
                }
            }
            
            $this->partnerRepository->update($partner->id, $partnerData);
            
            DB::commit();
            
            return redirect()->route('partners.profile')
                ->with('success', 'Perfil atualizado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar perfil: ' . $e->getMessage())
                ->withInput();
        }
    }
}