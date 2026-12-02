<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Session\Session;

class AuthService
{
    private int $identityDocument;
    private string $password;
    private Session $session;

    public function __construct(array $request, Session $session)
    {
        $this->identityDocument = $request['identity_document'];
        $this->password = $request['password'];
        $this->session = $session;
    }

    public function tryToLogin()
    {
        $user = User::where('identity_document', $this->identityDocument)->first();
        $accountInfo = $user->accountInfo;

        if(!Hash::check($this->password, $user->password)){
            return $this->wrongPassword($user);
        }

        if ($accountInfo->failed_login_attemps == 3){
            return $this->hasLockedAccount();
        }

        $accountInfo->failed_login_attemps = 0;

        $this->session->regenerate();

        return $user;

    }

    public function wrongPassword(User $user)
    {
        $user->accountInfo->failed_login_attemps += 1;


        throw new HttpException(401, 'Contraseña Incorrecta');
    }

    public function hasLockedAccount()
    {
        throw new HttpException(403, 'Cuenta de Usuario Bloqueada, Comuniquese con el Administrador del Sistema');
    }

    public function logout()
    {
        $this->session->invalidate();

        $this->session->regenerateToken();

        return;
    }

}
