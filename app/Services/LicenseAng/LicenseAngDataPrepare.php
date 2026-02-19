<?php 

namespace App\Services\LicenseAng;

class LicenseAngDataPrepare
{
    public function prepare(array $dados): array
    {
        return [
        'modulo' => $dados['modulo'] ?? null,
        'licenca' => $dados['licenca'] ?? null,
        'tempo' => $dados['tempo'] ?? null,
        'cod_empresa' => $dados['cod_empresa'] ?? null,

        'id_parceiro' => $dados['id_parceiro'] ?? 2,
        'nif' => $dados['nif'],

        'tipo_licenca' => $dados['tipo_licenca'] ?? 'Desktop',
        'situacao' => $dados['situacao'] ?? 'Teste',
        'status' => $dados['status'] ?? 'Activo',

        'dispositivos_permitidos' => $dados['dispositivos_permitidos'] ?? 1,
        'parceiro' => $dados['parceiro'] ?? 'APTO',

        'dispositivo' => $dados['dispositivo'] ?? null,
        'SO' => $dados['SO'] ?? null,
        'processador' => $dados['processador'] ?? null,

        'data_activacao' => $dados['data_activacao'] ?? now(),
        'data_renovacao' => $dados['data_renovacao'],

        'data_update' => now(),
        'data_criate' => now(),
        ];

    }
}