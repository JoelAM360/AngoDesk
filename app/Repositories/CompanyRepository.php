<?php

namespace App\Repositories;

use App\Models\Company;

class CompanyRepository
{
    /**
     * Find a company by its ID
     *
     * @param int $id
     * @return Company|null
     */
    public function findById(int $id)
    {
        return Company::find($id);
    }

    /**
     * Find a company by NIF
     *
     * @param string $nif
     * @return Company|null
     */
    public function findByNif(string $nif)
    {
        return Company::where('nif', $nif)->first();
    }

    /**
     * Get all companies
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Company::orderBy('nome', 'asc')->get();
    }

    /**
     * Create a new company
     *
     * @param array $data
     * @return Company
     */
    public function create(array $data)
    {
        return Company::create($data);
    }

    /**
     * Update a company
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data)
    {
        $company = $this->findById($id);

        if (!$company)
        {
            return false;
        }

        return $company->update($data);
    }

    /**
     * Delete a company
     *
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id)
    {
        $company = $this->findById($id);

        if (!$company)
        {
            return false;
        }

        return $company->delete();
    }

    /**
     * Search companies by term
     *
     * @param string $term
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function search(string $term)
    {
        return Company::where('nome', 'like', "%{$term}%")
            ->orWhere('nif', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->orWhere('contacto', 'like', "%{$term}%")
            ->orderBy('nome', 'asc')
            ->get();
    }
}