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
    private int $identityDocument;
    private string $password;

    #[Override]
    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            "password" => "password",
        ]);
        $this->identityDocument = $this->user->identity_document;
        $this->password = $this->user->password;

    }

    public function test_can_login_using_identity_document(): void
    {
        $response = $this->postJson('/api/v1/login', [
            "identity_document" => $this->identityDocument,
            "password" => $this->password,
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
        $response = $this->postJson('/api/v1/login', [
            "identity_document" => $this->identityDocument,
            "password" => "wrongPassword",
        ]);

        $response->assertStatus(401);
    }

    public function test_should_return_403_if_user_account_is_blocked(): void
    {
        $user = User::factory()->create([
            "password" => "password",
        ]);
        $accountInfo = AccountInfo::factory()->create([
            'user_id' => $user->id,
            'account_status' => 'Inactiva',
        ]);

        $response = $this->postJson('/api/v1/login', [
            "identity_document" => $user->identityDocument,
            "password" => $user->password,
        ]);

        $response->assertStatus(403);
    }

    public function test_cannot_login_if_user_account_is_not_activated(): void
    {
        $user = User::factory()->create();
        $accountInfo = AccountInfo::factory()->create([
            'user_id' => $user->id,
            'account_status' => 'En Espera de Activacion',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'identity_document' => $user->identity_document,
            'password' => $user->password,
        ]);

        $response->assertStatus(403);
    }

    public function test_can_logout(): void
    {
        $response = $this->withBasicAuth($this->identityDocument, $this->password)
                         ->postJson('/api/v1/logout');

        $response->assertStatus(200);
    }
}
