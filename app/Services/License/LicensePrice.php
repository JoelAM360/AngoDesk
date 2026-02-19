<?php

namespace App\Services\License;

class LicensePrice
{
    public function priceLicence(int $level, $users_length = null)
    {
        $prices = [
            '1' => 9500.0, //Anual -> N2 equivale a '1'
            '2' => $this->priceLicensTheOfSystemN1($users_length), //Anual -> N1 equivale a '2'
        ];
        return $prices[$level] ?? 0.0;
    }

    public function priceLicensTheOfSystemN1($users_length)
    {
        //Precificação por número de usuários para o parceiro N1 por cada licença de sistema: Anual
        $prices = [
            '1' => 12500.0, //1 usuário + 1 sessão
            '3' => 14500.0, //3 usuários + 3 sessões
            '5' => 16500.0, //5 usuários + 5 sessões
            '8' => 18500.0, //8 usuários + 8 sessões
            'ilimitado' => 20500.0, //Ilimitado usuários + ilimitado sessões
        ];
        return $prices[$users_length] ?? 0.0;
    }

    public function priceLicenceOffline(int $level)
    {
        $prices = [
            '1' => 7000, //Anual -> N2 equivale a 1
            '2' => 10000.0, //Anual-> N1 equivale a 2
        ];
        return $prices[$level] ?? 0.0;
    }

    public function calculateLicenseCost(array $data): float
    {
        $dias = $data['dias'] ?? $data['dias_custom'];
        $level = auth()->user()->level;

        //Preço Licença:
        if ($dias == '730')
        {
            return $data['precoBase'];
        }
        elseif ($data['tipo_licenca'] === 'Web')
        {
            //Divisor baseado na quantidade de dias:
            $divisor = ['180' => 2, '365' => 1, '90' => 3, '30' => 4];
            return $this->priceLicence($level, $data['dispositivos_permitidos']) / $divisor[$dias] ?? 0;
        }
        elseif ($data['tipo_licenca'] === 'Desktop')
        {
            return $this->priceLicenceOffline($level);
        }

        return 0.0;
    }
}