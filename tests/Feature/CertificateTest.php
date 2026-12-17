<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    private array $validData = [
        'full_name' => 'Ibroximov Islombek O‘g‘li',
        'training_hours' => 240,
        'categories' => 'B, C',
        'start_date' => '2026-01-10',
        'end_date' => '2026-04-10',
        'exam_date' => '2026-04-15',
        'meeting_number' => '12',
        'grade_yhhq' => 4,
        'grade_theory_practice' => 5,
        'grade_machine_control' => 3,
        'issue_date' => '2026-04-20',
        'commission_head_name' => 'Toshpo‘latov Anvar',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_guest_cannot_access_certificates(): void
    {
        $this->get('/certificates')->assertRedirect(route('login'));
    }

    public function test_user_can_create_certificate_and_pdf_is_generated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/certificates', $this->validData);

        $certificate = Certificate::first();
        $this->assertNotNull($certificate);
        $this->assertSame('000001', $certificate->certificate_number);
        $response->assertRedirect(route('certificates.show', $certificate));

        Storage::disk('public')->assertExists($certificate->pdf_path);
    }

    public function test_certificate_list_shows_created_certificate(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/certificates', $this->validData);

        $this->get('/certificates')
            ->assertOk()
            ->assertSee('Ibroximov Islombek')
            ->assertSee('000001');
    }

    public function test_qr_code_url_returns_pdf(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/certificates', $this->validData);
        $certificate = Certificate::first();

        $this->get(route('certificates.qr-code', [
            'certificate' => $certificate->id,
            'number' => $certificate->certificate_number,
        ]))->assertOk();

        $this->get(route('certificates.qr-code', [
            'certificate' => $certificate->id,
            'number' => '999999',
        ]))->assertNotFound();
    }

    public function test_user_can_update_and_delete_certificate(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/certificates', $this->validData);
        $certificate = Certificate::first();

        $data = $this->validData;
        $data['full_name'] = 'Valiyev Vali';

        $this->actingAs($user)
            ->put(route('certificates.update', $certificate), $data)
            ->assertRedirect(route('certificates.show', $certificate));

        $this->assertDatabaseHas('certificates', ['full_name' => 'Valiyev Vali']);

        $this->actingAs($user)
            ->delete(route('certificates.destroy', $certificate))
            ->assertRedirect(route('certificates.index'));

        $this->assertDatabaseCount('certificates', 0);
    }
}
