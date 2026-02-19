<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Find a user by ID
     *
     * @param int $id
     * @return User|null
     */
    public function findById(int $id)
    {
        return User::find($id);
    }

    /**
     * Find a user by email
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    /**
     * Get all users
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return User::orderBy('name', 'asc')->get();
    }

    /**
     * Get users by level
     *
     * @param string $level
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByLevel(string $level)
    {
        return User::where('level', $level)
            ->where('active', true)
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Create a new user
     *
     * @param array $data
     * @return User
     */
    public function create(array $data)
    {
        // Hash password if provided
        if (isset($data['password']))
        {
            $data['password'] = Hash::make($data['password']);
        }

        return User::create($data);
    }

    /**
     * Update a user
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data)
    {
        $user = $this->findById($id);

        if (!$user)
        {
            return false;
        }

        // Hash password if provided
        if (isset($data['password']) && !empty($data['password']))
        {
            $data['password'] = Hash::make($data['password']);
        }
        else
        {
            // Remove password field if empty to avoid updating with empty value
            unset($data['password']);
        }

        return $user->update($data);
    }

    /**
     * Activate or deactivate a user
     *
     * @param int $id
     * @param bool $active
     * @return bool
     */
    public function toggleActiveStatus(int $id, bool $active = true)
    {
        $user = $this->findById($id);

        if (!$user)
        {
            return false;
        }

        return $user->update(['active' => $active]);
    }

    /**
     * Delete a user
     *
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id)
    {
        $user = $this->findById($id);

        if (!$user)
        {
            return false;
        }

        return $user->delete();
    }
}