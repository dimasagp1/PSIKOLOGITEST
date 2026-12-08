<?php

namespace Tests\Feature;

use App\Models\TestAssignment;
use App\Models\TestSession;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TestAssignmentFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $email, string $role = 'user'): User
    {
        return User::create([
            'name' => 'Test ' . $role,
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => $role,
        ]);
    }

    public function test_registration_auto_assigns_kraeplin(): void
    {
        $email = 'auto.assign.temp@example.test';

        $this->post(route('register'), [
            'name' => 'Auto Assign User',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $user = User::where('email', $email)->firstOrFail();

        $this->assertDatabaseHas('test_assignments', [
            'user_id' => $user->id,
            'test_type' => 'kraeplin',
            'source' => 'auto',
            'assigned_by' => null,
            'status' => 'assigned',
        ]);

        $this->actingAs($user)->get(route('test.index'))->assertStatus(200);
    }

    public function test_hr_can_assign_test_to_user(): void
    {
        $hr = $this->makeUser('hr.assign.temp@example.test', 'hr');
        $user = $this->makeUser('user.assign.temp@example.test');

        $this->actingAs($hr)
            ->get(route('admin.users.assignments', $user))
            ->assertStatus(200);

        $response = $this->actingAs($hr)
            ->post(route('admin.users.assignments.store', $user), ['tests' => ['kraeplin']]);

        $response->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('test_assignments', [
            'user_id' => $user->id,
            'test_type' => 'kraeplin',
            'assigned_by' => $hr->id,
            'status' => 'assigned',
        ]);
    }

    public function test_user_without_assignment_cannot_start_test(): void
    {
        $user = $this->makeUser('user.no.assign.temp@example.test');

        $response = $this->actingAs($user)
            ->post(route('test.start'), ['assignment_id' => 999999]);

        $response->assertRedirect(route('test.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('test_sessions', ['user_id' => $user->id]);
    }

    public function test_user_with_assignment_can_start_kraeplin(): void
    {
        $hr = $this->makeUser('hr.start.temp@example.test', 'hr');
        $user = $this->makeUser('user.start.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'kraeplin',
            'assigned_by' => $hr->id,
            'status' => 'assigned',
        ]);

        $response = $this->actingAs($user)
            ->post(route('test.start'), ['assignment_id' => $assignment->id]);

        $response->assertRedirect(route('test.take'));

        $this->actingAs($user)->get(route('home'))->assertStatus(200);
        $this->actingAs($user)->get(route('test.index'))->assertStatus(200);
        $this->actingAs($user)->get(route('test.status'))->assertStatus(200);

        $this->assertDatabaseHas('test_sessions', [
            'user_id' => $user->id,
            'test_assignment_id' => $assignment->id,
            'is_completed' => false,
        ]);
        $this->assertDatabaseHas('test_assignments', [
            'id' => $assignment->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_hr_cannot_cancel_in_progress_assignment(): void
    {
        $hr = $this->makeUser('hr.cancel.temp@example.test', 'hr');
        $user = $this->makeUser('user.cancel.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'kraeplin',
            'assigned_by' => $hr->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->actingAs($hr)
            ->post(route('admin.users.assignments.store', $user), ['tests' => []])
            ->assertRedirect(route('admin.users'));

        $this->assertDatabaseHas('test_assignments', [
            'id' => $assignment->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_user_cannot_start_other_users_assignment(): void
    {
        $owner = $this->makeUser('owner.temp@example.test');
        $other = $this->makeUser('other.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $owner->id,
            'test_type' => 'kraeplin',
            'status' => 'assigned',
        ]);

        $response = $this->actingAs($other)
            ->post(route('test.start'), ['assignment_id' => $assignment->id]);

        $response->assertRedirect(route('test.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('test_sessions', ['user_id' => $other->id]);
    }

    public function test_hr_can_assign_msdt(): void
    {
        $hr = $this->makeUser('hr.msdt.temp@example.test', 'hr');
        $user = $this->makeUser('user.msdt.temp@example.test');

        $this->actingAs($hr)
            ->post(route('admin.users.assignments.store', $user), ['tests' => ['msdt', 'papi', 'disc']])
            ->assertRedirect(route('admin.users'));

        foreach (['msdt', 'papi', 'disc'] as $type) {
            $this->assertDatabaseHas('test_assignments', [
                'user_id' => $user->id,
                'test_type' => $type,
                'assigned_by' => $hr->id,
                'status' => 'assigned',
            ]);
        }
    }

    public function test_msdt_flow_stores_dummy_scoring_with_raw_answers(): void
    {
        $hr = $this->makeUser('hr.msdt.flow.temp@example.test', 'hr');
        $user = $this->makeUser('user.msdt.flow.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'msdt',
            'assigned_by' => $hr->id,
            'status' => 'assigned',
        ]);

        $this->actingAs($user)
            ->get(route('test.msdt.start', $assignment))
            ->assertRedirect(route('test.msdt.take', $assignment));

        $this->actingAs($user)
            ->get(route('test.msdt.take', $assignment))
            ->assertStatus(200);

        $this->actingAs($user)
            ->postJson(route('test.msdt.autosave', $assignment), [
                'answers' => ['1' => 'a', '2' => 'b'],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($user)
            ->postJson(route('test.msdt.submit', $assignment), [
                'answers' => ['1' => 'a', '2' => 'b'],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('psychological_test_results', [
            'test_assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'test_type' => 'msdt',
            'status' => 'completed',
            'validation_status' => 'unvalidated',
        ]);
        $this->assertDatabaseHas('test_assignments', [
            'id' => $assignment->id,
            'status' => 'completed',
        ]);

        $user->refresh();
        $this->assertTrue($user->has_taken_test);

        $this->actingAs($user)
            ->get(route('test.msdt.result', $assignment))
            ->assertStatus(200)
            ->assertSee('Tes selesai');

        $this->actingAs($hr)
            ->get(route('admin.test-results'))
            ->assertStatus(200);

        $result = \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame(config('scoring.version'), $result->final_score['meta']['norm_version']);
        $this->assertArrayHasKey('raw', $result->final_score);

        $this->actingAs($hr)
            ->get(route('admin.psychological-results.show', $result))
            ->assertStatus(200)
            ->assertSee('Hasil MSDT');
    }

    public function test_user_cannot_open_others_msdt_assignment(): void
    {
        $owner = $this->makeUser('msdt.owner.temp@example.test');
        $other = $this->makeUser('msdt.other.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $owner->id,
            'test_type' => 'msdt',
            'status' => 'assigned',
        ]);

        $this->actingAs($other)
            ->get(route('test.msdt.start', $assignment))
            ->assertNotFound();
    }

    public function test_take_page_shows_completion_dialog_and_separate_submit_button(): void
    {
        $user = $this->makeUser('user.dialog.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'papi',
            'status' => 'assigned',
        ]);

        $this->actingAs($user)->get(route('test.papi.start', $assignment));

        $this->actingAs($user)
            ->get(route('test.papi.take', $assignment))
            ->assertStatus(200)
            ->assertSee('Ada soal yang belum diisi')
            ->assertSee('Kumpulkan jawaban sekarang?')
            ->assertSee('id="psychSubmitButton"', false)
            ->assertSee('id="psychDialog"', false)
            ->assertSee('NAVIGASI SOAL')
            ->assertSee('DAFTAR SUB-TES')
            ->assertSee('test-shell')
            ->assertDontSee('class="main-sidebar', false)
            ->assertSee('id="psyFlagButton"', false)
            ->assertSee('id="psyNavToggle"', false)
            ->assertSee('id="psySaveBadge"', false);
    }

    public function test_papi_flow_calculates_raw_dimensions(): void
    {
        $user = $this->makeUser('user.papi.flow.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'papi',
            'status' => 'assigned',
        ]);

        $this->actingAs($user)
            ->get(route('test.papi.start', $assignment))
            ->assertRedirect(route('test.papi.take', $assignment));

        $this->actingAs($user)
            ->get(route('test.papi.take', $assignment))
            ->assertStatus(200)
            ->assertSee('NAVIGASI SOAL');

        $this->actingAs($user)
            ->postJson(route('test.papi.submit', $assignment), [
                'answers' => ['1' => 'a', '2' => 'b'],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $result = \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame(1, $result->final_score['role']['G']);
        $this->assertSame(1, $result->final_score['role']['T']);
        $this->assertSame(config('scoring.version'), $result->final_score['meta']['norm_version']);
        $this->assertSame('unvalidated', $result->validation_status);

        $this->actingAs($user)
            ->get(route('test.papi.result', $assignment))
            ->assertStatus(200)
            ->assertSee('Tes selesai');
    }

    public function test_disc_flow_calculates_reference_scores(): void
    {
        $user = $this->makeUser('user.disc.flow.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'disc',
            'status' => 'assigned',
        ]);

        $this->actingAs($user)
            ->get(route('test.disc.start', $assignment))
            ->assertRedirect(route('test.disc.take', $assignment));

        $this->actingAs($user)
            ->get(route('test.disc.take', $assignment))
            ->assertStatus(200)
            ->assertSee('paling menggambarkan')
            ->assertSee('NAVIGASI SOAL')
            ->assertSee('Paling<br>(Most)', false);

        $this->actingAs($user)
            ->postJson(route('test.disc.submit', $assignment), [
                'answers' => ['1' => ['p' => 1, 'k' => 4]],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $result = \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame(1, $result->final_score['most']['S']);
        $this->assertSame(1, $result->final_score['least']['C']);
        $this->assertSame(0.3, $result->final_score['position_change']['S']);
        $this->assertSame(-0.3, $result->final_score['position_change']['C']);
        $this->assertSame(config('scoring.version'), $result->final_score['meta']['norm_version']);
        $this->assertSame('unvalidated', $result->validation_status);

        $this->actingAs($user)
            ->get(route('test.disc.result', $assignment))
            ->assertStatus(200)
            ->assertSee('Tes selesai');
    }

    public function test_disc_rejects_same_statement_for_most_and_least(): void
    {
        $user = $this->makeUser('user.disc.same.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'disc',
            'status' => 'assigned',
        ]);

        $this->actingAs($user)->get(route('test.disc.start', $assignment));

        $this->actingAs($user)
            ->postJson(route('test.disc.submit', $assignment), [
                'answers' => ['1' => ['p' => 1, 'k' => 1]],
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $result = \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame('in_progress', $result->status);
    }

    public function test_expired_submit_still_collects_answers_without_extra_validation(): void
    {
        $user = $this->makeUser('user.disc.expired.temp@example.test');

        $assignment = TestAssignment::create([
            'user_id' => $user->id,
            'test_type' => 'disc',
            'status' => 'assigned',
        ]);

        $this->actingAs($user)->get(route('test.disc.start', $assignment));

        \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)
            ->update([
                'started_at' => now()->subMinutes(config('tests.disc.duration_minutes') + 1),
            ]);

        $this->actingAs($user)
            ->postJson(route('test.disc.submit', $assignment), [
                'answers' => ['1' => ['p' => 1, 'k' => 1]],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $result = \App\Models\PsychologicalTestResult::where('test_assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame('completed', $result->status);
        $this->assertStringContainsString('Dikumpulkan setelah batas waktu', $result->interpretation);
    }
}
