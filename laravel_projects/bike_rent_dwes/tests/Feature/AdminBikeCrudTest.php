<?php

namespace Tests\Feature;

use App\Models\Bike;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBikeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_a_bike(): void
    {
        $admin = User::factory()->admin()->create();
        $bikeData = [
            'serial_number' => 'BIKE-001',
            'model' => 'City Bike',
            'price_per_hour' => 5.50,
            'status' => 'available',
        ];

        $this->actingAs($admin)
            ->post(route('admin.bikes.store'), $bikeData)
            ->assertRedirect(route('admin.panel'))
            ->assertSessionHasNoErrors();

        $bike = Bike::where('serial_number', 'BIKE-001')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.bikes.edit', $bike))
            ->assertOk()
            ->assertViewIs('admin.bikes.edit');

        $this->put(route('admin.bikes.update', $bike), [
            ...$bikeData,
            'model' => 'Updated City Bike',
            'price_per_hour' => 7.25,
        ])
            ->assertRedirect(route('admin.panel'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bikes', [
            'id' => $bike->id,
            'serial_number' => 'BIKE-001',
            'model' => 'Updated City Bike',
            'price_per_hour' => '7.25',
            'status' => 'available',
        ]);
    }

    public function test_admin_can_delete_a_bike_without_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $bike = $this->createBike();

        $this->actingAs($admin)
            ->delete(route('admin.bikes.destroy', $bike))
            ->assertRedirect(route('admin.panel'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('bikes', ['id' => $bike->id]);
    }

    public function test_bikes_with_bookings_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $bike = $this->createBike();

        Booking::create([
            'user_id' => $user->id,
            'bike_id' => $bike->id,
            'start_time' => now()->addDay(),
            'end_time' => now()->addDays(2),
            'status' => 'pending',
            'total_cost' => 10,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.bikes.destroy', $bike))
            ->assertRedirect(route('admin.panel'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bikes', ['id' => $bike->id]);
        $this->assertDatabaseHas('bookings', ['bike_id' => $bike->id]);
    }

    public function test_regular_users_cannot_manage_bikes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.bikes.create'))
            ->assertRedirect(route('bikes.index'))
            ->assertSessionHas('error');
    }

    private function createBike(): Bike
    {
        return Bike::create([
            'serial_number' => 'BIKE-001',
            'model' => 'City Bike',
            'price_per_hour' => 5.50,
            'status' => 'available',
        ]);
    }
}
