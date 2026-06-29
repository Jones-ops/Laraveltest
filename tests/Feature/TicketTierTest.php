<?php

use App\Models\Event;
use App\Models\TicketTier;
use App\Models\User;

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'Database\Seeders\RolePermissionSeeder']);

    $this->user = User::factory()->create();
    $this->user->givePermissionTo([
        'ticket_tiers.view',
        'ticket_tiers.create',
        'ticket_tiers.update',
        'ticket_tiers.delete',
        'ticket_tiers.publish',
    ]);

    $this->event = Event::factory()->create();
});

test('store creates a tier', function () {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/ticket-tiers', [
            'event_id' => $this->event->id,
            'name' => 'Early Bird',
            'price' => 99.00,
            'quantity' => 100,
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['message', 'data' => ['id', 'name', 'price', 'quantity']]);

    $this->assertDatabaseHas('ticket_tiers', [
        'name' => 'Early Bird',
        'event_id' => $this->event->id,
    ]);
});

test('name uniqueness is enforced per event', function () {
    TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'name' => 'VIP',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/ticket-tiers', [
            'event_id' => $this->event->id,
            'name' => 'VIP',
            'price' => 199.00,
            'quantity' => 50,
        ]);

    $response->assertStatus(422);
});

test('same name allowed across different events', function () {
    $event2 = Event::factory()->create();
    TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'name' => 'VIP',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/ticket-tiers', [
            'event_id' => $event2->id,
            'name' => 'VIP',
            'price' => 199.00,
            'quantity' => 50,
        ]);

    $response->assertStatus(201);
});

test('availableOnChannel returns all-channel and matching-channel tiers', function () {
    $allChannel = TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'sales_channels' => null,
    ]);
    $webOnly = TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'sales_channels' => ['web'],
    ]);
    TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'sales_channels' => ['mobile'],
    ]);

    $results = TicketTier::availableOnChannel('web')->get();

    expect($results)->toHaveCount(2)
        ->and($results->pluck('id'))->toContain($allChannel->id, $webOnly->id);
});

test('publish flips is_published to true', function () {
    $tier = TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'is_published' => false,
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/ticket-tiers/{$tier->id}/publish");

    $response->assertStatus(200);
    $this->assertDatabaseHas('ticket_tiers', [
        'id' => $tier->id,
        'is_published' => true,
    ]);
});

test('destroy soft deletes the tier', function () {
    $tier = TicketTier::factory()->create([
        'event_id' => $this->event->id,
        'name' => 'Test Tier',
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->deleteJson("/api/ticket-tiers/{$tier->id}");

    $response->assertStatus(200);
    $this->assertSoftDeleted('ticket_tiers', ['id' => $tier->id]);

    $indexResponse = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/ticket-tiers');

    $indexResponse->assertJsonMissing(['id' => $tier->id]);
});
