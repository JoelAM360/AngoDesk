<?php

namespace App\Repositories;

use App\Models\Partner;
use App\Models\User;

class PartnerRepository
{
    /**
     * Find a partner by ID
     */
    public function findById(int $id)
    {
        return Partner::find($id);
    }

    /**
     * Find a partner by user ID
     */
    public function findByUserId(int $userId)
    {
        return Partner::where('user_id', $userId)->first();
    }

    /**
     * Get all partners
     */
    public function getAll()
    {
        return Partner::with('user')->orderBy('company_name', 'asc')->get();
    }

    /**
     * Create a new partner
     */
    public function create(array $data, User $user)
    {
        $partnerData = array_merge($data, ['user_id' => $user->id]);
        return Partner::create($partnerData);
    }

    /**
     * Update a partner
     */
    public function update(int $id, array $data)
    {
        $partner = $this->findById($id);

        if (!$partner)
        {
            return false;
        }

        return $partner->update($data);
    }

    /**
     * Delete a partner
     */
    public function delete(int $id)
    {
        $partner = $this->findById($id);

        if (!$partner)
        {
            return false;
        }

        return $partner->delete();
    }

    /**
     * Get a count of licenses issued by a partner
     */
    public function getLicenseCount(int $partnerId)
    {
        $partner = $this->findById($partnerId);

        if (!$partner)
        {
            return 0;
        }

        return $partner->licenses()->count();
    }

    //User logged in
    public function getLoggedInPartner()
    {
        $user = auth()->user();

        if (!$user)
        {
            return null;
        }

        return $this->findByUserId($user->id);
    }
}