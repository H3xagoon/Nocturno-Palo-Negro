<?php

namespace App\Services;

use App\Models\User;
use App\Exceptions\AccountLockedException;
use Exception;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\LockedHttpException;

class AuthService
{

    public function authenticate(array $credentials)
    {
        $user = $this->retrieveUserByIdentifier($credentials);
        $password = $credentials['password'];
        $accountInfo = $user->accountInfo;

        if(!Hash::check($password, $user->password)){
            return $this->wrongPassword($user);
        }

        if ($accountInfo->failed_login_attemps == 3){
            return $this->throwLockedAccountException();
        }

        $accountInfo->failed_login_attemps = 0;

        return $user;

    }

    public function retrieveUserByIdentifier(array $credentials){
        $identifier = array_first($credentials);

        $user = match(array_key_first($credentials)){
            "identity_document" => User::where('identity_document', $identifier)->first(),
        };

        return $user;
    }

    public function wrongPassword(User $user)
    {
        $user->accountInfo->failed_login_attemps += 1;


        throw new HttpException(401, 'Contraseña Incorrecta');
    }

    public function throwLockedAccountException()
    {
        throw new AccountLockedException();
    }

}
