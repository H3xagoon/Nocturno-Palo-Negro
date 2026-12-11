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
            "failed_login_attempts" => 0,
        ]);
    }

    public function test_this_should_return_true_on_inactive_status(): void
    {
        $isActive = $this->accountInfo->isActive();

        $this->assertIsBool($isActive);
        $this->assertEquals(true, $isActive);
    }

    public function test_this_can_increment_failed_login_attempts(): void
    {
        $this->accountInfo->failed_login_attempts = 2;

        $this->accountInfo->addFailedLoginAttempt();

        $this->assertEquals(3, $this->accountInfo->failed_login_attempts);
    }

    public function test_this_cannot_increment_failed_login_attempts_if_equals_3(): void
    {
        $this->accountInfo->failed_login_attempts = 3;

        $this->accountInfo->addFailedLoginAttempt();

        $this->assertEquals(3, $this->accountInfo->failed_login_attempts);
    }

}
