<?php

namespace App\Services;

use App\Mail\PartnerSuggestionMail;
use App\Repositories\PartnerRepository;
use App\Repositories\SuggestionRepository;
use Exception;
use Illuminate\Support\Facades\Mail;

class SuggetionService
{
    protected $suggestionRepository;
    protected $partnerRepository;

    /**
     * LicenseAIService constructor.
     */
    public function __construct(
        SuggestionRepository $suggestionRepository,
        PartnerRepository $partnerRepository,
    ) {
        $this->suggestionRepository = $suggestionRepository;
        $this->partnerRepository = $partnerRepository;

    }

    public function create(array $data)
    {
        $count = count($data['partner_name']);

        for ($i = 0; $i < $count; $i++)
        {
            $this->suggestionRepository->create([
                'partner_id' => $data['partner_id'],
                'partner_name' => $data['partner_name'][$i],
                'telefone' => $data['telefone'][$i],
                'company_name' => $data['company_name'][$i],
                'email' => $data['email'][$i] ?? null,
                'atividade' => $data['atividade'][$i] ?? null,
                'city' => $data['city'][$i],
                'provincia' => $data['provincia'][$i],
                'obs' => $data['obs'][$i] ?? null,
            ]);

            // Montar dados individuais para o e-mail
            $individualData = [
                'partner_id' => $data['partner_id'],
                'partner_name' => $data['partner_name'][$i],
                'telefone' => $data['telefone'][$i],
                'company_name' => $data['company_name'][$i],
                'email' => $data['email'][$i] ?? null,
                'atividade' => $data['atividade'][$i] ?? null,
                'city' => $data['city'][$i],
                'provincia' => $data['provincia'][$i],
                'obs' => $data['obs'][$i] ?? null,
            ];

            Mail::to('partnership@angomanage.com')->send(new PartnerSuggestionMail($individualData));
        }
    }

    public function addBonusPorIndicar($data)
    {
        try
        {
            $this->suggestionRepository->update($data['id'], ['status' => 'aceite']);
            $partner = $this->partnerRepository->findById($data['partner_id']);
            $balance_free = $partner->balance_free + 5000;

            $this->partnerRepository->update($data['partner_id'], ['balance_free' => $balance_free]);
        }
        catch (Exception $e)
        {
            throw new Exception("Erro ao aprovar. Tente novamente mais tarde!");
        }
    }
}