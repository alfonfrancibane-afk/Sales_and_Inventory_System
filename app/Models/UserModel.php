<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Allowed fields - ensure 'updated_at' is here if you decide to add it to DB later
    protected $allowedFields    = ['name', 'email', 'password', 'created_at'];

    // If you have a 'created_at' column, let CI4 handle it automatically
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // Keep empty if you don't have updated_at column

    // --- VALIDATION ---
    protected $validationRules = [
        'name'     => 'required|min_length[3]',
        // The {id} part tells CI4: "Ignore this user's ID when checking if email is unique"
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        // We change 'required' to 'permit_empty' so it doesn't fail during Edit if left blank
        'password' => 'permit_empty|min_length[5]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already registered in our Sari-Store system.',
        ],
    ];

    // --- AUTO-HASHING ---
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        // Only hash the password if it is actually provided/changed
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            // If updating and password is empty, remove it from the data array 
            // so we don't overwrite the existing password with an empty string
            unset($data['data']['password']);
        }
        
        return $data;
    }
}