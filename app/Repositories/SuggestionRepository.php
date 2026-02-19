<?php

namespace App\Repositories;

use App\Models\Suggestion;

//Classe Para Lidar com os dados do Banco de Dados da Licença ANGOMANGE,ou seja, o banco secundario
class SuggestionRepository extends AbstractRepository
{
    public function __construct()
    {
        parent::__construct(new Suggestion());
    }
}