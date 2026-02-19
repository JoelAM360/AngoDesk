<?php

namespace App\Repositories;
use DB;

class AcessoRepository
{
   public function createAcessOfTheUser(int $pessoaId, int $empresaId, string $email): bool
    {
        return DB::connection('mysql_secondary')->table('p_acesso')->insert([
            'id_pessoa' => $pessoaId,
            'username' => trim($email),
            'password' => $this->passwd('1234'),
            'grupo' => 'Administrador',
            'estado' => 'Activo',
            'acesso' => 1,
            'pos' => 0,
            'id_empresa' => $empresaId,
            'data' => now(),
        ]);
    }

    public function passwd(string $password): string
    {
        define("CONF_PASSWD_ALGO", PASSWORD_DEFAULT);
        define("CONF_PASSWD_OPTION", ["cost" => 10]);

        if (!empty(password_get_info($password)['algo']))
        {
            return $password;
        }

        return password_hash($password, CONF_PASSWD_ALGO, CONF_PASSWD_OPTION);
    }

    //Delete Company Acessos
    public function deleteCompanyAcessos(int $companyId)
    {
        return DB::connection('mysql_secondary')
            ->table('p_acesso')
            ->where('id_empresa', $companyId)
            ->delete();
    }

}
