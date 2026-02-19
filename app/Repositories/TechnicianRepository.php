<?php

namespace App\Repositories;
use App\Models\Technician;

class TechnicianRepository extends AbstractRepository
{

    public function __construct()
    {
        parent::__construct(new Technician());
    }

}