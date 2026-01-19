<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('events list can be viewed by public', function () {
    $response = $this->get('/events');
    $response->assertStatus(200);
});

test('authenticated user can create event', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/events', [
        'title' => 'Community Cleanup',
        'description' => 'Cleaning the park',
        'date' => '2023-12-01',
        'time' => '09:00',
        'location' => 'Central Park',
        'max_attendees' => 50,
    ]);

    $response->assertRedirect('/events');
    $this->assertDatabaseHas('events', ['title' => 'Community Cleanup']);
});

test('users cannot delete events they did not create', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($user)->delete("/events/{$event->id}");

    $response->assertStatus(403); // Forbidden
    $this->assertDatabaseHas('events', ['id' => $event->id]);
});

test('event owner can delete their event', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete("/events/{$event->id}");

    $response->assertRedirect('/events');
    $this->assertDatabaseMissing('events', ['id' => $event->id]);
});
