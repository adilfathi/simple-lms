<?php

namespace App\Services\Admin;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users
     */
    public function getAll()
    {
        return DB::table('users')
            ->select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get user by ID
     */
    public function getById(int $id)
    {
        return $this->userRepository->getBasicInfo($id);
    }

    /**
     * Update user
     */
    public function update(int $id, array $data): array
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'User tidak ditemukan',
            ];
        }

        // Check if trying to delete self
        if (isset($data['delete']) && $data['delete'] && auth()->id() == $id) {
            return [
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri',
            ];
        }

        $updateData = [];
        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
        }
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        if (isset($data['role'])) {
            $updateData['role'] = $data['role'];
        }
        if (isset($data['password']) && !empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $updateData['updated_at'] = now();

        DB::table('users')->where('id', $id)->update($updateData);

        return [
            'success' => true,
            'data' => $this->userRepository->getBasicInfo($id),
        ];
    }

    /**
     * Delete user
     */
    public function delete(int $id): array
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'User tidak ditemukan',
            ];
        }

        // Check if trying to delete self
        if (auth()->id() == $id) {
            return [
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri',
            ];
        }

        DB::table('users')->where('id', $id)->delete();

        return [
            'success' => true,
            'message' => 'User berhasil dihapus',
        ];
    }
}

