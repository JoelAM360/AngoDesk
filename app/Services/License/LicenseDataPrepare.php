<?php

namespace App\Services\License;
use Carbon\Carbon;

class LicenseDataPrepare
{
    public function prepare(array $dados): array
    {
        return [
        //Dados da Empresa
        'company_id' => $dados['company_id'], // obrigatório
        'partner_id' => $dados['partner_id'] ?? null,
        'cod_empresa' => $dados['cod_empresa'] ?? null,
        'technician_id' => $dados['technician_id'] ?? null,
        
        //Dados da Licença
        'tipo_licenca' => $dados['tipo_licenca'], // obrigatório
        'modulo' => $dados['modulo'], // obrigatório
        'situacao' => $dados['situacao'] ?? 'Producao',
        'dispositivos_permitidos' => $dados['dispositivos_permitidos'] ?? null,
        'numero_de_usuario' => $dados['numero_de_usuario'] ?? 1,
        
        //Dados do Computador
        'PC_nome' => $dados['PC_nome'],
        'sistema_operativo' => $dados['sistema_operativo'],
        'processador' => $dados['processador'] ?? 'Generico',
        'hd' => $dados['hd'] ?? '0',
        'placa' => $dados['placa'] ?? '0',

        //Tempo da Licenç e Hash
        'hash' => $dados['hash'],
        'tempo' => $dados['tempo'] ?? 365,
        
        //Status da Licença
        'estado' => $dados['estado'] ?? 'Pendente',
        
        //Datas de Renovação e Activação
        'data_renovacao' => $dados['data_renovacao'],
        'data_activacao' => $dados['data_activacao'] ?? Carbon::now(),
        ];
    }
}
