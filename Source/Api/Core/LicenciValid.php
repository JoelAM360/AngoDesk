<?php

namespace Source\Api\Core;

use App\Models\License;
use App\Models\Company;
use DateTime;
use Illuminate\Support\Facades\DB;
use Source\Api\Core\AsymmetricCrypto;


/**
 * Class LicenciValid
 *
 * @package Source\Support
 */
class LicenciValid
{
    private $database;

    /**
     * Verifica e valida a licença do sistema
     *
     * @return void
     */
    public function verifyLicenca($id)
    {
        // Busca informações da empresa
        $company = DB::connection('mysql_secondary')
            ->table('empresa')
            ->where('id', $id)
            ->first();

        if (!$company)
        {
            // Empresa não encontrada
            return;
        }

        if ($this->validaLicence($company))
        {
            // Licença criada com sucesso
            return;
        }

        // Controla licença existente
        $this->controlaLicenca($company);
    }

    /**
     * Verifica se a empresa tem licença ou está válida, se não tem, insere uma licença temporária
     * 
     * @param object $data
     * @return bool
     */
    private function validaLicence($data)
    {
        // Busca licença existente para a empresa
        $das = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('cod_empresa', $data->id)
            ->first();

        // Se não existir licença, cria uma nova
        if (!$das)
        {
            $licenca = [
                'modulo' => "Todos",
                'licenca' => $this->createHash($data),
                'tempo' => AsymmetricCrypto::encrypt("15"),
                'cod_empresa' => $data->id,
                'tipo_licenca' => "Desktop",
                'situacao' => "Teste",
                'status' => "Activo",
                'dispositivos_permitidos' => 1,
                'parceiro' => "APTO",
                'dispositivo' => gethostname(),
                'SO' => PHP_OS,
                'processador' => "Generico",
                'data_activacao' => date("Y-m-d H:i:s"),
                'data_update' => date("Y-m-d H:i:s"),
                'data_criate' => date("Y-m-d H:i:s"), // Considere renomear para created_at em futuras atualizações
            ];

            // Insere no banco de dados
            $insertId = DB::connection('mysql_secondary')
                ->table('ep_config')
                ->insertGetId($licenca);

            return $insertId > 0;
        }

        return false;
    }

    /**
     * Função que controla a licença e valida
     * 
     * @param object $data
     * @return bool true|false
     */
    private function controlaLicenca($data)
    {
        // Busca licença existente para a empresa
        $das = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('cod_empresa', $data->id)
            ->first();

        if ($das)
        {
            // Decodifica informações da licença
            $codigo = explode(";", AsymmetricCrypto::decrypt($das->licenca));
            $dias = AsymmetricCrypto::decrypt($das->tempo);
            $ultimo = "0";

            // Verifica se a licença expirou
            if ($dias <= 0 && $das->status == "Activo")
            {
                // Atualiza status para expirado
                $updated = DB::connection('mysql_secondary')
                    ->table('ep_config')
                    ->where('id_confi', $das->id_confi)
                    ->update([
                        'tempo' => AsymmetricCrypto::encrypt($ultimo),
                        'status' => "Expirado",
                        'data_update' => date("Y-m-d H:i:s")
                    ]);

                return $updated;
            }

            // Calcula dias restantes
            $data1 = date("Y-m-d");
            $data2 = explode(":", $codigo[3]);
            $dias = round((strtotime($data2[1]) - strtotime($data1)) / (60 * 60 * 24));

            // Verifica se precisa atualizar o contador de dias
            if ($das->data_update != date("Y-m-d"))
            {
                $temp = explode(":", $codigo[1]);

                // Atualiza tempo restante
                $updated = DB::connection('mysql_secondary')
                    ->table('ep_config')
                    ->where('id_confi', $das->id_confi)
                    ->update([
                        'tempo' => AsymmetricCrypto::encrypt((string)$dias),
                        'data_renovacao' => $data2[1],
                        'data_update' => date("Y-m-d H:i:s")
                    ]);

                return $updated;
            }

            return false;
        }

        return false;
    }

    /**
     * Cria um hash criptografado para a licença
     * 
     * @param object $data
     * @return string
     */
    private function createHash($data)
    {
        $mensagem = $data->nif . ";tempo:15;data_inicial:" . date("Y-m-d") . ";data_expira:" . date('Y-m-d', strtotime('+14 days'));
        return AsymmetricCrypto::encrypt($mensagem);
    }

    /**
     * Obtém informações completas da licença pelo ID
     * 
     * @param int $id
     * @return object|null
     */
    public function getLicencaById($id)
    {
        return DB::connection('mysql_secondary')
            ->table('ep_config')
            ->join('empresa', 'ep_config.cod_empresa', '=', 'empresa.id')
            ->select(
                'ep_config.*',
                'empresa.nome',
                'empresa.nif',
                'empresa.email',
                'empresa.tel_um',
                'empresa.cidade',
                'empresa.regime'
            )
            ->where('ep_config.id_confi', $id)
            ->first();
    }

    /**
     * Renova uma licença existente
     * 
     * @param int $id ID da licença
     * @param int $dias Número de dias para renovar
     */
    public function renovarLicenca($id, $dias = 30, $resetDays = false)
    {
        // Busca a licença
        $licenca = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->first();

        if (!$licenca)
        {
            return false;
        }


        // Busca a empresa
        $empresa = DB::connection('mysql_secondary')
            ->table('empresa')
            ->where('id', $licenca->cod_empresa)
            ->first();

        if (!$empresa)
        {
            return false;
        }

        $dataActiva = new DateTime($licenca->data_activacao);


        if ($resetDays)
        {
            $dataRenovacao = new DateTime();
            #$dataActiva = new DateTime($licenca->data_activacao);
        }
        else
        {
            $dataRenovacao = new DateTime($licenca->data_renovacao);
        }

        $dataClone = clone $dataRenovacao;

        // Capturar a hora, minutos e segundos atuais
        $horaAtual = (new DateTime())->format('H');
        $minutoAtual = (new DateTime())->format('i');
        $segundoAtual = (new DateTime())->format('s');

        // Adicionar os dias sem perder a hora original
        $dataClone->modify('+' . $dias . ' days');

        // Reaplicar a hora original
        $dataClone->setTime($horaAtual, $minutoAtual, $segundoAtual);
        $qtd_dias = $dataActiva->diff($dataClone)->days;

        // Cria novo hash para a licença
        $novaLicenca = $empresa->nif . ";tempo:{$qtd_dias};data_inicial:" . date("Y-m-d") . ";data_expira:" . date('Y-m-d', strtotime("+{$qtd_dias} days"));
        $licencaEncriptada = AsymmetricCrypto::encrypt($novaLicenca);

        // Atualiza a licença
        $updated = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->update([
                'licenca' => $licencaEncriptada,
                'tempo' => AsymmetricCrypto::encrypt((string)$qtd_dias),
                'status' => 'Activo',
                'situacao' => 'Activo',
                'data_activacao' => $resetDays ? date("Y-m-d H:i:s") : $dataActiva,
                'data_renovacao' => $dataClone,
                'data_update' => date("Y-m-d H:i:s")
            ]);

        return $updated;
    }

    /**
     * Bloqueia ou desbloqueia uma licença
     * 
     * @param int $id ID da licença
     * @param bool $bloquear True para bloquear, False para desbloquear
     * @return bool
     */
    public function bloquearLicenca($id, $bloquear = true)
    {
        $status = $bloquear ? 'Suspensa' : 'Activo';
        $situacao = $bloquear ? 'Bloqueado' : 'Activo';

        $updated = DB::connection('mysql_secondary')
            ->table('ep_config')
            ->where('id_confi', $id)
            ->update([
                'status' => $status,
                'situacao' => $situacao,
                'data_update' => date("Y-m-d H:i:s")
            ]);

        return $updated;
    }
}