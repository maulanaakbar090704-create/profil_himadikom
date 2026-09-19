<?php

namespace Tests\Feature;

use App\Models\Aspiration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test homepage loads successfully.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('HIMADIKOM');
        $response->assertSee('Sekolah Vokasi Universitas Pakuan');
    }

    /**
     * Test profile page loads successfully.
     */
    public function test_profile_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('profile'));

        $response->assertStatus(200);
        $response->assertSee('Visi Organisasi');
        $response->assertSee('Filosofi Lambang');
        $response->assertSee('Badan Pengurus Harian (BPH)');
    }

    /**
     * Test divisions page loads successfully.
     */
    public function test_divisions_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('divisions'));

        $response->assertStatus(200);
        $response->assertSee('6 Divisi Unggulan');
        $response->assertSee('Litbang');
        $response->assertSee('Kominfo');
    }

    /**
     * Test programs page loads successfully.
     */
    public function test_programs_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('programs'));

        $response->assertStatus(200);
        $response->assertSee('Program Kerja');
        $response->assertSee('DIKOM IT FESTIVAL 2026');
    }

    /**
     * Test aspirations page loads successfully.
     */
    public function test_aspirations_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('aspirations'));

        $response->assertStatus(200);
        $response->assertSee('Kotak Aspirasi');
        $response->assertSee('Sampaikan Aspirasi');
    }

    /**
     * Test student can submit an aspiration.
     */
    public function test_student_can_submit_aspiration(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'is_anonymous' => false,
            'study_program' => 'Manajemen Informatika (D3)',
            'category' => 'Akademik & Pelatihan',
            'message' => 'Workshop koding sangat bermanfaat untuk mahasiswa!',
        ];

        $response = $this->postJson(route('aspirations.store'), $payload);

        $response->assertStatus(201);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('aspirations', [
            'name' => 'Budi Santoso',
            'message' => 'Workshop koding sangat bermanfaat untuk mahasiswa!',
        ]);
    }

    /**
     * Test user can like an aspiration.
     */
    public function test_user_can_like_aspiration(): void
    {
        $aspiration = Aspiration::create([
            'name' => 'Test Mahasiswa',
            'study_program' => 'Teknik Komputer (D3)',
            'category' => 'Fasilitas Kampus',
            'message' => 'Tingkatkan bandwidth internet lab komputer',
            'likes_count' => 5,
        ]);

        $response = $this->postJson(route('aspirations.like', $aspiration->id));

        $response->assertStatus(200);
        $response->assertJsonPath('likes_count', 6);
        $this->assertEquals(6, $aspiration->fresh()->likes_count);
    }
}
