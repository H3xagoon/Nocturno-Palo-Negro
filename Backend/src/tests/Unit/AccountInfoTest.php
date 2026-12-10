<?php


namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\AccountInfo;

class AccountInfoTest extends TestCase
{
    public function test_this_should_return_true_on_inactive_status(): void
    {
        $accountInfo = new AccountInfo();

        $accountInfo->fill([
            "user_id" => 1,
            "activation_code" => null,
            "account_status" => 'Activa',
            "failed_login_attemps" => 0,
        ]);

        $isActive = $accountInfo->isActive();

        $this->assertIsBool($isActive);
        $this->assertEquals(true, $isActive);
    }
}
