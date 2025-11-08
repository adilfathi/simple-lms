<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class UserRepository extends BaseRepository
{
    protected $table = 'users';

    /**
     * Get user by email
     */
    public function findByEmail(string $email, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('email', $email)
            ->first();
    }

    /**
     * Get users by role
     */
    public function getByRole(string $role, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('role', $role)
            ->get();
    }

    /**
     * Get user basic info
     */
    public function getBasicInfo(int $userId)
    {
        return DB::table($this->table)
            ->where('id', $userId)
            ->select('id', 'name', 'email', 'role')
            ->first();
    }

    /**
     * Count users by role
     */
    public function countByRole(string $role): int
    {
        return DB::table($this->table)
            ->where('role', $role)
            ->count();
    }
}

