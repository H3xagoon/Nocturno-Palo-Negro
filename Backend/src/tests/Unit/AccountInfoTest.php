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
        $this->accountInfo->account_status = 'Inactiva';

        $isInactive = $this->accountInfo->isInactive();

        $this->assertIsBool($isInactive);
        $this->assertEquals(true, $isInactive);
    }

    public function test_this_should_return_false_on_active_status(): void
    {
        $status = $this->accountInfo->isInactive();

        $this->assertIsBool($status);
        $this->assertEquals(false, $status);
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

    public function test_this_block_user_account_info(): void
    {
        $this->accountInfo->blockAccount();
        $isInactive = $this->accountInfo->isInactive();
        $status = $this->accountInfo->account_status;

        $this->assertEquals(true, $isInactive);
        $this->assertEquals('Inactiva', $status);
    }

    public function test_this_should_clear_failed_login_attempts(): void
    {
        $this->accountInfo->failed_login_attempts = 3;
        $attempts = $this->accountInfo->failed_login_attempts;

        $this->accountInfo->clearFailedLoginAttempts();

        $this->assertNotEquals($attempts, $this->accountInfo->failed_login_attempts);
        $this->assertEquals(0, $this->accountInfo->failed_login_attempts);
    }

}
