<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_auth_pages_but_must_log_in_to_view_listings(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/properties')->assertRedirect(route('login'));
    }

    public function test_registration_logs_in_the_new_user(): void
    {
        $this->post('/register', [
            'name' => 'Taylor User',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('properties.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'taylor@example.com']);
    }

    public function test_registration_rejects_an_existing_email_address(): void
    {
        User::factory()->create(['email' => 'taylor@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Another User',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_valid_login_and_logout_manage_the_session(): void
    {
        $user = User::factory()->create([
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('properties.index'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_users_can_browse_every_listing_but_only_manage_their_own(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $property = $owner->properties()->create([
            'title' => 'Family House',
            'property_image' => 'properties/house.jpg',
            'description' => 'A house with three bedrooms.',
            'location' => 'Main Street',
            'price' => 250000,
            'contact_number' => '555-0100',
        ]);

        $this->actingAs($otherUser)
            ->get('/properties')
            ->assertOk()
            ->assertSee('Family House')
            ->assertSee($owner->name)
            ->assertDontSee('Edit');

        $this->actingAs($otherUser)
            ->get(route('properties.edit', $property))
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->delete(route('properties.destroy', $property))
            ->assertNotFound();

        $this->assertDatabaseHas('properties', ['id' => $property->id]);
    }

    public function test_owner_can_publish_update_and_delete_a_listing(): void
    {
        $user = User::factory()->create();
        Storage::fake('public');
        $this->actingAs($user);

        $this->post(route('properties.store'), [
            'title' => 'First Home',
            'property_image' => UploadedFile::fake()->createWithContent(
                'home.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/U3sAAAAASUVORK5CYII=')
            ),
            'description' => 'A small starter home.',
            'location' => 'Oak Road',
            'price' => '125000.00',
            'contact_number' => '555-0123',
        ])->assertRedirect(route('properties.mine'));

        $property = Property::firstOrFail();
        $this->assertSame($user->id, $property->user_id);
        Storage::disk('public')->assertExists($property->property_image);

        $this->put(route('properties.update', $property), [
            'title' => 'Updated Home',
            'description' => 'A larger starter home.',
            'location' => 'Pine Road',
            'price' => '135000.00',
            'contact_number' => '555-0456',
        ])->assertRedirect(route('properties.mine'));

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Updated Home',
        ]);

        $this->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.mine'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_invalid_login_shows_an_error(): void
    {
        $this->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }
}
