<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\InputBag;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{
    private int $identityDocument;
    private string $password;

    public function __construct(InputBag $validated)
    {
        $this->identityDocument = $validated->has('identityDocument');
        $this->password = $validated->has('password');
    }

    public function tryToLogin(){
        $user = User::where('identity_document', $this->identityDocument);

        if (Hash::make($this->password) != $user->password){
            return $this->userNotAuthenticated($user);
        }

    }

    public function userNotAuthenticated(User $user){
        $user->failed_login_attemps += 1;

        throw new HttpException(401, 'Credenciales de Acceso Incorrectas');
    }
}
