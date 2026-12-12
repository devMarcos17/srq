<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function registerUser(array $data): User
    {
        if($data['name'] === '' || $data['email'] === '' || $data['password'] === ''){
            throw new Exception('Preencha todos os campos');
        }
        else{
            $user = new User();
            
            $user->name = $data['name'];
            $user->name = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->role = 'admin';

            $user->fill($data);
            $user->save();
            
            return $user;
        }
    }
}