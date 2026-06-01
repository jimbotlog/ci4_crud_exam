<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Point this model to our target data table
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Allowed fields configuration to enable safe mass assignment operations
    protected $allowedFields = [
        'name', 
        'email', 
        'password',
        'student_id', 
        'course', 
        'year_level',
        'section', 
        'phone', 
        'address', 
        'profile_image'
    ];

    // Dates tracking configurations
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Custom profile update method wrapper 
     * Passes parameters directly down to core CI4 framework update engines
     */
    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}