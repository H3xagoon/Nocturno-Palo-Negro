<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['activation_code', 'account_status', 'failed_login_attempts'])]
#[Hidden(['activation_code'])]
class AccountInfo extends Model
{
    use HasFactory;

    protected $table = 'accounts_info';

    protected function user(){
        return $this->belongsTo(User::class);
    }

    public function isInactive(): bool
    {
        if ($this->account_status === 'Activa'){
            return false;
        }

        return true;
    }

    public function addFailedLoginAttempt(): void
    {
        if ($this->failed_login_attempts >= 3){
            return;
        }

        $this->failed_login_attempts += 1;
        return;
    }

    public function blockAccount(): void
    {
        $this->account_status = 'Inactiva';
        return;
    }

    public function clearFailedLoginAttempts(): void
    {
        $this->failed_login_attempts = 0;
        return;
    }

}
