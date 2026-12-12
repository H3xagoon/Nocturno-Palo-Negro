<?php

namespace App\Services;

use App\Models\User;
use App\Exceptions\AccountLockedException;
use App\Exceptions\InvalidCredentialsException;
use App\Models\AccountInfo;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{

    public function authenticate(array $credentials)
    {
        $user = $this->retrieveUserByIdentifier($credentials);
        $password = $credentials['password'];
        $accountInfo = $user->accountInfo;

        if ($accountInfo->failed_login_attempts >= 3 || $accountInfo->isInactive()){
            return $this->throwLockedAccountException();
        }

        if(!Hash::check($password, $user->password)){
            return $this->wrongPassword($accountInfo);
        }

        $accountInfo->clearFailedLoginAttempts();
        $accountInfo->save();

        return $user;

    }

    public function retrieveUserByIdentifier(array $credentials){
        $identifier = array_first($credentials);

        $user = match(array_key_first($credentials)){
            "identity_document" => User::where('identity_document', $identifier)->first(),
        };

        return $user;
    }

    public function wrongPassword(AccountInfo $accountInfo)
    {
        if ($accountInfo->failed_login_attempts >= 3){
            $accountInfo->blockAccount();
        }

        $accountInfo->addFailedLoginAttempt();
        $accountInfo->save();

        throw new InvalidCredentialsException();
    }

    public function throwLockedAccountException()
    {
        throw new AccountLockedException();
    }

}
