<?php

namespace Tests\Feature;

use App\Domain\Audit\Models\ActivityLog;
use App\Domain\Society\Models\Society;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function createSociety(string $name): Society
    {
        return Society::create([
            'name' => $name,
            'address' => '123 Test Street',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pincode' => '302012',
        ]);
    }

    public function test_user_cannot_access_another_societys_data_via_header(): void
    {
        $societyA = $this->createSociety('Society A');
        $societyB = $this->createSociety('Society B');

        $userA = User::factory()->create(['is_superadmin' => false]);
        $userA->societies()->attach($societyA->id);

        $response = $this->actingAs($userA, 'sanctum')
            ->withHeader('X-Society-Id', $societyB->id)
            ->getJson('/api/v2/audit-logs');

        $response->assertStatus(403)
            ->assertJson(['message' => 'You do not have access to this society.']);
    }

    public function test_activity_log_is_scoped_to_current_society(): void
    {
        $societyA = $this->createSociety('Society A');
        $societyB = $this->createSociety('Society B');

        $userA = User::factory()->create(['is_superadmin' => false]);
        $userA->societies()->attach($societyA->id);

        ActivityLog::withoutSocietyScope()->create([
            'society_id' => $societyA->id,
            'user_id' => $userA->id,
            'action' => 'created',
            'model_type' => 'TestModel',
            'model_id' => 1,
        ]);

        ActivityLog::withoutSocietyScope()->create([
            'society_id' => $societyB->id,
            'user_id' => $userA->id,
            'action' => 'created',
            'model_type' => 'TestModel',
            'model_id' => 2,
        ]);

        $response = $this->actingAs($userA, 'sanctum')
            ->withHeader('X-Society-Id', $societyA->id)
            ->getJson('/api/v2/audit-logs');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals($societyA->id, $response->json('data.0.society_id'));
    }
}
