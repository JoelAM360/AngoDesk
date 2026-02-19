<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromArray, WithHeadings
{
    protected $data;
    public function __construct($data){
        $this->data = $data;
    }

    public function headings():array 
    {
        return [
            'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'nationality',
        'city',
        'neighborhood',
        'house_number',
        'province',
        'gender',
        'password',
        'level',
        'active',
        ];
    }
    public function array():array
    {
        return $this->data->toArray();
    }
}
