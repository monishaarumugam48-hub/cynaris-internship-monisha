<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CapstoneTest extends TestCase
{
    use RefreshDatabase;

    private function validJob(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Junior Laravel Developer',
            'company' => 'Cynaris Solutions',
            'location' => 'Bengaluru',
            'type' => 'full-time',
            'salary_range' => '4-6 LPA',
            'description' => 'Build and maintain Laravel features with a friendly team.',
            'status' => 'open',
        ], $overrides);
    }

    /* ================= THE 5 REQUIRED TESTS ================= */

    /** 1. The job board loads and lists open jobs */
    public function test_job_board_loads_and_lists_open_jobs(): void
    {
        JobListing::factory()->create(['title' => 'Senior Laravel Developer', 'status' => 'open']);
        JobListing::factory()->create(['title' => 'Hidden Closed Job', 'status' => 'closed']);

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('Senior Laravel Developer')
            ->assertDontSee('Hidden Closed Job');
    }

    /** 2. Authentication: registration (with the custom phone field) */
    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Monisha Test',
            'email' => 'monisha@example.com',
            'phone' => '9876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'monisha@example.com', 'phone' => '9876543210']);
    }

    /** 3. CRUD create: a logged-in employer posts a job */
    public function test_employer_can_post_a_job(): void
    {
        $employer = User::factory()->create();

        $response = $this->actingAs($employer)->post(route('jobs.store'), $this->validJob());

        $job = JobListing::where('title', 'Junior Laravel Developer')->firstOrFail();
        $response->assertRedirect(route('jobs.show', $job));
        $this->assertDatabaseHas('job_listings', [
            'title' => 'Junior Laravel Developer',
            'user_id' => $employer->id,
        ]);
    }

    /** 4. Relationship and business rule: apply once only */
    public function test_candidate_can_apply_once(): void
    {
        $candidate = User::factory()->create();
        $job = JobListing::factory()->create(['status' => 'open']);
        $data = ['cover_letter' => 'I would love to join your team and keep learning.'];

        $this->actingAs($candidate)
            ->post(route('applications.store', $job), $data)
            ->assertRedirect(route('jobs.show', $job));

        $this->assertDatabaseHas('job_applications', [
            'job_listing_id' => $job->id,
            'user_id' => $candidate->id,
        ]);

        // Applying a second time must not create another row
        $this->actingAs($candidate)->post(route('applications.store', $job), $data);
        $this->assertDatabaseCount('job_applications', 1);
    }

    /** 5. REST API: public list works, guests cannot create (401) */
    public function test_api_lists_jobs_and_blocks_guests_from_creating(): void
    {
        JobListing::factory()->count(3)->create(['status' => 'open']);

        $this->getJson('/api/jobs')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'title', 'company', 'location', 'type']], 'meta' => ['total']]);

        $this->postJson('/api/jobs', $this->validJob())->assertUnauthorized();
        $this->assertDatabaseCount('job_listings', 3);
    }

    /* ================= EXTRA TESTS (stretch goal) ================= */

    public function test_only_the_owner_can_delete_a_job(): void
    {
        $job = JobListing::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->delete(route('jobs.destroy', $job))->assertForbidden();
        $this->assertDatabaseHas('job_listings', ['id' => $job->id]);

        $this->actingAs($job->user)->delete(route('jobs.destroy', $job))->assertRedirect(route('jobs.mine'));
        $this->assertDatabaseMissing('job_listings', ['id' => $job->id]);
    }

    public function test_guest_is_redirected_from_the_post_job_page(): void
    {
        $this->get(route('jobs.create'))->assertRedirect(route('login'));
    }

    public function test_user_cannot_apply_to_their_own_job(): void
    {
        $job = JobListing::factory()->create(['status' => 'open']);

        $this->actingAs($job->user)
            ->post(route('applications.store', $job), ['cover_letter' => 'I would like to apply to my own job.'])
            ->assertForbidden();
    }

    public function test_api_user_with_token_can_create_a_job(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/jobs', $this->validJob())
            ->assertCreated()
            ->assertJsonPath('data.title', 'Junior Laravel Developer');
    }
}