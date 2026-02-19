<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerBalanceRecharge;
use App\Services\PartnerBalanceService;
use App\Http\Requests\PartnerBalanceRechargeRequest;
use App\Http\Requests\ProcessRechargeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerBalanceController extends Controller
{
    protected $balanceService;

    public function __construct(PartnerBalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
        $this->middleware('permission:view balance')->only('transactions');
        $this->middleware('permission:approve balance')->only('processRecharge');
        //$this->middleware('permission:create balance')->only('processRechargeForm', /*'storeRecharge', */'depositarSaldo');
        $this->middleware('auth');
    }

    /**
     * Display partner balance dashboard.
     */
    public function dashboard(Partner $partner)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        $summary = $this->balanceService->getPartnerBalanceSummary($partner);
        $transactions = $this->balanceService->getPartnerTransactions($partner, 10);
        $recharges = $this->balanceService->getPartnerRecharges($partner, 5);

        #dd($summary);
        return view('partner.balance.dashboard', compact('partner', 'summary', 'transactions', 'recharges'));
    }

    /**
     * Display partner balance transactions.
     */
    public function transactions(Partner $partner, Request $request)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        $transactions = $this->balanceService->getPartnerTransactions($partner, 15);

        return view('partner.balance.transactions', compact('partner', 'transactions'));
    }

    /**
     * Display partner balance recharges.
     */
    public function recharges(Partner $partner, Request $request)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        $recharges = $this->balanceService->getPartnerRecharges($partner, 15);

        return view('partner.balance.recharges', compact('partner', 'recharges'));
    }

    public function depositarSaldo(Partner $partner)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        if (!$partner->requiresBalance()) {
            return redirect()->back()->with('error', 'Este parceiro não requer sistema de saldo.');
        }

        return view('partner.balance.deposit-saldo', compact('partner'));
    }

    /**
     * Show the form for creating a new recharge request.
     */
    public function createRecharge(Partner $partner)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        if (!$partner->requiresBalance()) {
            return redirect()->back()->with('error', 'Este parceiro não requer sistema de saldo.');
        }
        
        return view('partner.balance.create-recharge', compact('partner'));
    }

    /**
     * Store a newly created recharge request.
     */
    public function storeRecharge(Partner $partner, PartnerBalanceRechargeRequest $request)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $partner->id) {
            abort(403, 'Acesso negado.');
        }

        try {

            $valor = $request->amount;

            // removendo tudo que não é número, ponto ou vírgula
            $valor = trim($valor);

            // 1) remover separadores de milhar (.)
            $valor = str_replace('.', '', $valor);

            // 2) trocar vírgula por ponto
            $valor = str_replace(',', '.', $valor);

            $request->merge([
                'amount' => $valor
            ]);

            $recharge = $this->balanceService->requestRecharge($partner, $request->all());

            return redirect()->route('partner.balance.recharges', $partner)
                ->with('success', 'Pedido de recarga criado com sucesso. Aguarde a aprovação.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display all pending recharges (admin only).
     */
    public function pendingRecharges(Request $request)
    {
        // Only level 4 users can access this
        if (Auth::user()->level <= 2) {
            abort(403, 'Acesso negado.');
        }

        $recharges = $this->balanceService->getPendingRecharges(15);

        return view('partner.balance.pending-recharges', compact('recharges'));
    }

    /**
     * Show the form for processing a recharge.
     */
    public function processRechargeForm(PartnerBalanceRecharge $recharge)
    {
        return view('partner.balance.process-recharge', compact('recharge'));
    }

    /**
     * Process a recharge request (approve or reject).
     */
    public function processRecharge(PartnerBalanceRecharge $recharge, ProcessRechargeRequest $request)
    {
        // Only level 4 users can access this
        if (Auth::user()->level <=2 ) {
            abort(403, 'Acesso negado.');
        }

        try {
            $this->balanceService->processRecharge($recharge, $request);

            $status = $request->validated()['status'];
            $message = $status === 'approved' ? 'Recarga aprovada com sucesso.' : 'Recarga rejeitada.';

            return redirect()->route('partner.balance.pending-recharges')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show recharge details.
     */
    public function showRecharge(PartnerBalanceRecharge $recharge)
    {
        if (Auth::user()->isPartner() && Auth::user()->partner->id !== $recharge->partner_id) {
            abort(403, 'Acesso negado.');
        }

        return view('partner.balance.show-recharge', compact('recharge'));
    }

    /**
     * Get license cost information via AJAX.
     */
    public function getLicenseCost(Request $request, Partner $partner)
    {
        $request->validate([
            'license_type' => 'required|string|in:standard,premium,enterprise',
            'duration' => 'required|integer|min:1|max:365',
        ]);

        $costInfo = $this->balanceService->getLicenseCostInfo(
            $partner,
            $request->license_type,
            $request->duration
        );

        return response()->json($costInfo);
    }
} 