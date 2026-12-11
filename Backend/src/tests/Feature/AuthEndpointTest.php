<?php

namespace Tests\Feature;

use App\Models\AccountInfo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Override;

class AuthEndpointTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private AccountInfo $accountInfo;
    private AuthEndpointTest $response;

    #[Override]
    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            "password" => "password"
        ]);
        $this->accountInfo = AccountInfo::factory()->create([
            "user_id" => $this->user->id
        ]);
        $this->response = $this->from('localhost:8000/sanctum/csrf-cookie');

    }

    public function test_can_login_using_identity_document(): void
    {
        $response = $this->response->postJson('/api/v1/login', [
            "identity_document" => $this->user->identity_document,
            "password" => "password",
        ]);

        $response->assertStatus(200);
    }

    /* public function test_student_can_login_using_scholar_identity_document(): void */
    /* { */
    /*     $student =  */
    /**/
    /*     $response = $this->postJson('/api/v1/login', [ */
    /*         'scholar_identity_document' => $ */
    /*     ]) */
    /* } */

    public function test_should_return_401_on_failed_login(): void
    {
        $response = $this->response->postJson('/api/v1/login', [
            "identity_document" => $this->user->identity_document,
            "password" => "wrongPassword",
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            "message" => "Credenciales Invalidas",
        ]);
    }

    public function test_should_return_403_if_user_account_is_blocked(): void
    {
        $user = User::factory()->create();
        $accountInfo = AccountInfo::factory()->create([
            'user_id' => $user->id,
            'account_status' => 'Inactiva',
            'failed_login_attempts' => 3
        ]);

        $response = $this->postJson('/api/v1/login', [
            "identity_document" => $user->identity_document,
            "password" => "password",
        ]);

        $response->assertStatus(403);
    }

    public function test_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
                         ->postJson('/api/v1/logout');

        $response->assertNoContent();
    }
}
