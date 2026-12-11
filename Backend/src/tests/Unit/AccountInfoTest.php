<?php


namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\AccountInfo;
use Override;

class AccountInfoTest extends TestCase
{
    protected AccountInfo $accountInfo;

    public function setUp(): void
    {
        parent::setUp();

        $this->accountInfo = new AccountInfo();

        $this->accountInfo->fill([
            "user_id" => 1,
            "activation_code" => null,
            "account_status" => 'Activa',
            "failed_login_attemps" => 0,
        ]);
    }

    public function test_this_should_return_true_on_inactive_status(): void
    {
        $isActive = $this->accountInfo->isActive();

        $this->assertIsBool($isActive);
        $this->assertEquals(true, $isActive);
    }
}
