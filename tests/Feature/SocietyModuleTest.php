<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Society;

class SocietyModuleTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private function createSociety(User $user, array $overrides = []): Society
    {
        $data = array_merge([
            'name' => 'Society Name',
            'address' => 'This is the address.',
            'contact' => 9983045201,
            'description' => 'This is the description.',
            'country' => 105,
            'state' => 29,
            'city' => 1306,
            'postcode' => 302012,
        ], $overrides);

        $this->actingAs($user)->post('/api/societies', $data)->assertStatus(200);

        return Society::latest('id')->firstOrFail();
    }

    /**
     * php artisan test --filter SocietyModuleTest
     * > The user can view the create society page
     * @return void
     */
    public function test_authenticated_user_can_view_create_society_page()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/society/create');

        $response->assertStatus(200);
        $response->assertSee("Create society");
    }

    /**
     * php artisan test --filter SocietyModuleTest
     * > This function tests that a user can view the society listing page
     */
    public function test_authenticated_user_can_view_listing_society_page()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/society/list');

        $response->assertStatus(200);
        $response->assertSee("Societies");
    }

    /**
     * php artisan test --filter SocietyModuleTest
     * > A user can create a society
     */
    public function test_authenticated_user_can_create_society()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        $data = [
            'name' => 'Society Name',
            'address' => 'This is the address.',
            'contact' => 9983045201,
            'description' => 'This is the description.',
            'country' => 105,
            'state' => 29,
            'city' => 1306,
            'postcode' => 302012,
        ];

        $response = $this->actingAs($user)->post('/api/societies', $data);

        $this->assertDatabaseHas('societies', $data);

        $society = Society::latest('id')->firstOrFail();

        $this->assertEquals('Society Name', $society->name);
        $this->assertEquals('This is the address.', $society->address);
        $this->assertEquals(9983045201, $society->contact);
        $this->assertEquals('This is the description.', $society->description);
        $this->assertEquals(105, $society->country);
        $this->assertEquals(29, $society->state);
        $this->assertEquals(1306, $society->city);
        $this->assertEquals(302012, $society->postcode);

        $response->assertStatus(200);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_disable_society()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->get(route('societies.disable', $society->id));

        $response->assertStatus(200);
        $response->assertSee("Record disabled successfully.");
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_enable_society()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->get(route('societies.enable', $society->id));

        $response->assertStatus(200);
        $response->assertSee("Record enabled successfully.");
    }

    // API Tests Starts From Here.

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_create_society_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        $data = [
            'name' => 'Society Name',
            'address' => 'This is the address.',
            'contact' => 9983045201,
            'description' => 'This is the description.',
            'country' => 105,
            'state' => 29,
            'city' => 1306,
            'postcode' => 302012,
        ];

        $response = $this->actingAs($user)->post('/api/societies', $data);

        $this->assertDatabaseHas('societies', $data);

        $society = Society::latest('id')->firstOrFail();

        $this->assertEquals('Society Name', $society->name);
        $this->assertEquals('This is the address.', $society->address);
        $this->assertEquals(9983045201, $society->contact);
        $this->assertEquals('This is the description.', $society->description);
        $this->assertEquals(105, $society->country);
        $this->assertEquals(29, $society->state);
        $this->assertEquals(1306, $society->city);
        $this->assertEquals(302012, $society->postcode);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => "Record created successfully.",
        ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_update_society_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $data = [
            'name' => 'Updated Society Name',
            'address' => 'This is the updated address.',
            'contact' => 9983045201,
            'description' => 'This is the updated description.',
            'country' => 105,
            'state' => 29,
            'city' => 1306,
            'postcode' => 302012,
        ];

        $this->actingAs($user)->put(route('societies.update', $society->id), $data)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Record updated successfully.",
            ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_see_society_list_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $this->createSociety($user);

        $response = $this->actingAs($user)->get('/api/societies');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => "Records retrieved successfully.",
        ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_view_a_society_details_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->get(route('societies.show', $society->id));

        $response
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Record retrieved successfully.",
            ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_enable_society_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->get(route('societies.enable', $society->id));

        $response
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Record enabled successfully.",
            ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_disable_society_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->get(route('societies.disable', $society->id));

        $response
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Record disabled successfully.",
            ]);
    }

    /**
     * For running this specific test.
     * php artisan test --filter SocietyModuleTest
     */
    public function test_authenticated_user_can_delete_society_api()
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();
        $society = $this->createSociety($user);

        $response = $this->actingAs($user)->delete(route('societies.destroy', $society->id));

        $response
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => "Record deleted successfully.",
            ]);
    }
}
