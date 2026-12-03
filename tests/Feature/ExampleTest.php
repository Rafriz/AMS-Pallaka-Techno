<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_forgot_password_page_renders(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertOk();
        $response->assertSee('Lupa Kata Sandi?');
        $response->assertSee('Ganti Kata Sandi');
    }

    public function test_user_can_log_in_and_view_dashboard_counts(): void
    {
        $user = User::create([
            'name' => 'Halisah',
            'nik' => '1234567890',
            'email' => 'halisah@example.test',
            'password' => 'secret-password',
        ]);

        Letter::create([
            'type' => 'incoming',
            'number' => 'SM/TEST/001',
            'subject' => 'Surat uji dashboard',
            'document_date' => '2025-10-02',
            'status' => 'new',
        ]);

        $response = $this->post('/login', [
            'username' => '1234567890',
            'password' => 'secret-password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertNotNull($response->getCookie(Auth::guard()->getRecallerName()));
        $this->assertAuthenticatedAs($user);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, Halisah!')
            ->assertSee('Jumlah Surat Masuk')
            ->assertDontSee('Aktifitas Surat Terbaru');
    }

    public function test_authenticated_user_can_save_outgoing_letter_as_draft(): void
    {
        $user = User::create([
            'name' => 'Halisah',
            'nik' => '1234567890',
            'email' => 'outgoing@example.test',
            'password' => 'secret-password',
        ]);

        $response = $this->actingAs($user)->post(route('outgoing-letters.store'), [
            'reference_number' => 'REF/001/2025',
            'reference_date' => '2025-10-01',
            'category' => 'Surat Dinas',
            'confidentiality' => 'Biasa',
            'urgency' => 'Penting',
            'template' => 'Surat Dinas',
            'body' => 'Undangan rapat koordinasi internal.',
            'main_unit' => 'Administrasi',
            'main_recipient' => 'Direktur',
            'copy_unit' => 'Keuangan',
            'copy_recipient' => 'Manajer',
            'verifier' => 'Kepala Bagian',
            'signatory' => 'Direktur',
            'delivery_method' => 'electronic',
            'action' => 'draft',
        ]);

        $response->assertRedirect(route('outgoing-letters.create'));
        $this->assertDatabaseHas('letters', [
            'type' => 'outgoing',
            'reference_number' => 'REF/001/2025',
            'subject' => 'Undangan rapat koordinasi internal.',
            'status' => 'draft',
            'created_by' => $user->id,
        ]);
    }

    public function test_legacy_plaintext_password_is_migrated_on_login_with_remember_me(): void
    {
        $user = User::create([
            'name' => 'Legacy User',
            'nik' => '9876543210',
            'email' => 'legacy@example.test',
            'password' => 'LegacyPass123',
        ]);

        $user->setRawAttributes(array_merge($user->getAttributes(), ['password' => 'LegacyPass123']));
        $user->saveQuietly();

        $response = $this->post('/login', [
            'username' => '9876543210',
            'password' => 'LegacyPass123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('bcrypt', password_get_info($user->fresh()->getRawOriginal('password'))['algoName']);
        $this->assertNotNull($response->getCookie(Auth::guard()->getRecallerName()));
    }
}
