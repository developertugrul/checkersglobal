<?php

namespace App\Services\Users;

use App\Models\User;
use App\Repositories\Users\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users with pagination and filters
     */
    public function getUsers($filters = [], $perPage = 15)
    {
        return $this->userRepository->getUsers($filters, $perPage);
    }

    /**
     * Get user by ID
     */
    public function getUserById($id)
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Create new user
     */
    public function createUser($data)
    {
        try {
            // Hash password if provided
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            // Set default values
            $data['is_active'] = $data['is_active'] ?? true;
            $data['email_verified_at'] = $data['email_verified_at'] ?? now();

            $user = $this->userRepository->create($data);

            Log::info('User created successfully', ['user_id' => $user->id, 'email' => $user->email]);

            return [
                'success' => true,
                'user' => $user,
                'message' => 'User created successfully!'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to create user', ['error' => $e->getMessage(), 'data' => $data]);
            return [
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update user
     */
    public function updateUser($id, $data)
    {
        try {
            $user = $this->userRepository->findById($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found!'
                ];
            }

            // Hash password if provided and changed
            if (isset($data['password']) && !empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user = $this->userRepository->update($id, $data);

            Log::info('User updated successfully', ['user_id' => $user->id, 'email' => $user->email]);

            return [
                'success' => true,
                'user' => $user,
                'message' => 'User updated successfully!'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to update user', ['error' => $e->getMessage(), 'user_id' => $id, 'data' => $data]);
            return [
                'success' => false,
                'message' => 'Failed to update user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        try {
            $user = $this->userRepository->findById($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found!'
                ];
            }

            // Prevent deleting admin users
            if ($user->is_admin) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete admin users!'
                ];
            }

            $this->userRepository->delete($id);

            Log::info('User deleted successfully', ['user_id' => $id, 'email' => $user->email]);

            return [
                'success' => true,
                'message' => 'User deleted successfully!'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to delete user', ['error' => $e->getMessage(), 'user_id' => $id]);
            return [
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Change user password
     */
    public function changePassword($id, $newPassword)
    {
        try {
            $user = $this->userRepository->findById($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found!'
                ];
            }

            $this->userRepository->update($id, [
                'password' => Hash::make($newPassword)
            ]);

            Log::info('User password changed successfully', ['user_id' => $id]);

            return [
                'success' => true,
                'message' => 'Password changed successfully!'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to change user password', ['error' => $e->getMessage(), 'user_id' => $id]);
            return [
                'success' => false,
                'message' => 'Failed to change password: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Toggle user active status
     */
    public function toggleUserStatus($id)
    {
        try {
            $user = $this->userRepository->findById($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found!'
                ];
            }

            $newStatus = !$user->is_active;
            $this->userRepository->update($id, ['is_active' => $newStatus]);

            Log::info('User status toggled', ['user_id' => $id, 'new_status' => $newStatus]);

            return [
                'success' => true,
                'message' => 'User status updated successfully!',
                'is_active' => $newStatus
            ];

        } catch (\Exception $e) {
            Log::error('Failed to toggle user status', ['error' => $e->getMessage(), 'user_id' => $id]);
            return [
                'success' => false,
                'message' => 'Failed to update user status: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get user statistics
     */
    public function getUserStats()
    {
        return $this->userRepository->getUserStats();
    }

    /**
     * Search users
     */
    public function searchUsers($query, $perPage = 15)
    {
        return $this->userRepository->searchUsers($query, $perPage);
    }
}
