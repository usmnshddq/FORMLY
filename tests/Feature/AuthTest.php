<?php

namespace Tests\Feature;

use App\Models\User;
use DateTimeImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\Auth\UserMetaData;
use Kreait\Firebase\Auth\UserRecord;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\Auth\ApiConnectionFailed;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Kreait\Firebase\Exception\Auth\UserNotFound;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Lcobucci\JWT\Token\DataSet;
use Lcobucci\JWT\UnencryptedToken;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function fakeFirebaseAuth(): MockInterface
    {
        $auth = Mockery::mock(FirebaseAuth::class);

        Firebase::swap(new class($auth)
        {
            public function __construct(private FirebaseAuth $auth) {}

            public function auth(): FirebaseAuth
            {
                return $this->auth;
            }
        });

        return $auth;
    }

    private function fakeIdToken(string $uid): UnencryptedToken
    {
        $token = Mockery::mock(UnencryptedToken::class);
        $token->shouldReceive('claims')->andReturn(new DataSet(['sub' => $uid], ''));

        return $token;
    }

    private function fakeUserRecord(
        string $uid,
        ?string $email,
        ?string $displayName = null,
        bool $disabled = false
    ): UserRecord {
        $now = new DateTimeImmutable;

        return new UserRecord(
            uid: $uid,
            email: $email,
            emailVerified: true,
            displayName: $displayName,
            phoneNumber: null,
            photoUrl: null,
            disabled: $disabled,
            metadata: new UserMetaData($now, $now, null, null),
            providerData: [],
            mfaInfo: null,
            passwordHash: null,
            passwordSalt: null,
            customClaims: [],
            tenantId: null,
            tokensValidAfterTime: null,
        );
    }

    public function test_login_requires_id_token(): void
    {
        $this->postJson('/firebase/login', [])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Token autentikasi tidak ditemukan. Silakan coba lagi.')
            ->assertJsonValidationErrors('idToken');

        $this->assertGuest();
    }

    public function test_login_validates_remember_option(): void
    {
        $this->postJson('/firebase/login', [
            'idToken' => 'valid-token',
            'remember' => 'bukan-boolean',
        ])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Opsi ingat saya tidak valid.')
            ->assertJsonValidationErrors('remember');

        $this->assertGuest();
    }

    public function test_login_rejects_invalid_firebase_token(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->with('invalid-token', false, 30)
            ->andThrow(new FailedToVerifyToken('The token is invalid'));

        $this->postJson('/firebase/login', ['idToken' => 'invalid-token'])
            ->assertStatus(401)
            ->assertJsonPath('message', 'Sesi autentikasi tidak valid atau telah kedaluwarsa. Silakan coba lagi.');

        $this->assertGuest();
    }

    public function test_login_returns_service_unavailable_when_firebase_public_keys_cannot_be_fetched(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andThrow(new FailedToVerifyToken('The inner handler failed in fetching keys: cURL error 6'));

        $this->postJson('/firebase/login', ['idToken' => 'some-token'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan autentikasi sedang tidak tersedia. Silakan coba beberapa saat lagi.');

        $this->assertGuest();
    }

    public function test_login_returns_service_unavailable_when_firebase_api_connection_fails(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andReturn($this->fakeIdToken('firebase-uid-1'));
        $auth->shouldReceive('getUser')
            ->once()
            ->with('firebase-uid-1')
            ->andThrow(new ApiConnectionFailed('Unable to connect to the API'));

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan autentikasi sedang tidak tersedia. Silakan coba beberapa saat lagi.');

        $this->assertGuest();
    }

    public function test_login_rejects_firebase_user_not_found(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andReturn($this->fakeIdToken('firebase-uid-hilang'));
        $auth->shouldReceive('getUser')
            ->once()
            ->with('firebase-uid-hilang')
            ->andThrow(new UserNotFound("No user with uid 'firebase-uid-hilang' found."));

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertStatus(401)
            ->assertJsonPath('message', 'Akun tidak ditemukan di Firebase. Silakan daftar terlebih dahulu.');

        $this->assertGuest();
    }

    public function test_login_rejects_token_without_user_id(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $token = Mockery::mock(UnencryptedToken::class);
        $token->shouldReceive('claims')->andReturn(new DataSet([], ''));
        $auth->shouldReceive('verifyIdToken')->once()->andReturn($token);

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertStatus(401)
            ->assertJsonPath('message', 'Token Firebase tidak valid.');

        $this->assertGuest();
    }

    public function test_login_creates_local_user_and_authenticates(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->with('valid-token', false, 30)
            ->andReturn($this->fakeIdToken('firebase-uid-1'));
        $auth->shouldReceive('getUser')
            ->once()
            ->with('firebase-uid-1')
            ->andReturn($this->fakeUserRecord('firebase-uid-1', 'budi@example.com', 'Budi Santoso'));

        $response = $this->postJson('/firebase/login', [
            'idToken' => 'valid-token',
            'remember' => true,
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Login berhasil.')
            ->assertJsonPath('redirect', route('dashboard'))
            ->assertCookie(auth()->guard('web')->getRecallerName());

        $user = User::where('firebase_uid', 'firebase-uid-1')->firstOrFail();

        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('budi@example.com', $user->email);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_updates_existing_local_user_by_firebase_uid(): void
    {
        $user = User::factory()->create([
            'firebase_uid' => 'firebase-uid-1',
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andReturn($this->fakeIdToken('firebase-uid-1'));
        $auth->shouldReceive('getUser')
            ->once()
            ->with('firebase-uid-1')
            ->andReturn($this->fakeUserRecord('firebase-uid-1', 'baru@example.com', 'Nama Baru'));

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertOk()
            ->assertJsonPath('redirect', route('dashboard'));

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertSame(1, User::count());
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_email_owned_by_another_firebase_uid(): void
    {
        $existingUser = User::factory()->create([
            'firebase_uid' => 'firebase-uid-lama',
            'email' => 'sama@example.com',
        ]);

        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andReturn($this->fakeIdToken('firebase-uid-baru'));
        $auth->shouldReceive('getUser')
            ->once()
            ->with('firebase-uid-baru')
            ->andReturn($this->fakeUserRecord('firebase-uid-baru', 'sama@example.com', 'Pengguna Baru'));

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertStatus(409)
            ->assertJsonPath('message', 'Email sudah terdaftar di sistem.');

        $this->assertGuest();
        $this->assertSame(1, User::count());
        $this->assertSame('firebase-uid-lama', $existingUser->fresh()->firebase_uid);
    }

    public function test_login_rejects_disabled_firebase_user(): void
    {
        $auth = $this->fakeFirebaseAuth();
        $auth->shouldReceive('verifyIdToken')
            ->once()
            ->andReturn($this->fakeIdToken('firebase-uid-1'));
        $auth->shouldReceive('getUser')
            ->once()
            ->andReturn($this->fakeUserRecord('firebase-uid-1', 'budi@example.com', 'Budi', true));

        $this->postJson('/firebase/login', ['idToken' => 'valid-token'])
            ->assertStatus(403)
            ->assertJsonPath('message', 'Akun ini telah dinonaktifkan.');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_logout_invalidates_session_and_redirects_to_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_away_from_auth_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
        $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard'));
    }
}
