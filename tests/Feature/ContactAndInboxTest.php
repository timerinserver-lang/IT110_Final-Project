<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactAndInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_submit_a_contact_message(): void
    {
        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => 'Ana Reyes',
                'email' => 'ana@example.com',
                'message' => 'Hello, I would like to discuss a freelance web project.',
            ])
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ana Reyes',
            'email' => 'ana@example.com',
            'read_at' => null,
        ]);
    }

    public function test_invalid_contact_submission_shows_validation_errors(): void
    {
        $this->from(route('home'))
            ->post(route('contact.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'message' => 'short',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_guests_and_non_owners_cannot_access_inbox(): void
    {
        $message = ContactMessage::factory()->create();
        $visitor = User::factory()->create(['is_owner' => false]);

        $this->get(route('admin.inbox.index'))->assertRedirect(route('login'));

        $this->actingAs($visitor)->get(route('admin.inbox.index'))->assertForbidden();
        $this->actingAs($visitor)->patch(route('admin.inbox.read', $message))->assertForbidden();
        $this->actingAs($visitor)->delete(route('admin.inbox.destroy', $message))->assertForbidden();
    }

    public function test_owner_can_view_inbox_mark_message_as_read_and_delete(): void
    {
        $owner = User::factory()->owner()->create();
        $message = ContactMessage::factory()->create(['read_at' => null]);

        $this->actingAs($owner)
            ->get(route('admin.inbox.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/Inbox')
                ->has('messages', 1));

        $this->actingAs($owner)
            ->patch(route('admin.inbox.read', $message))
            ->assertRedirect(route('admin.inbox.index'));

        $this->assertNotNull($message->fresh()->read_at);

        $this->actingAs($owner)
            ->delete(route('admin.inbox.destroy', $message))
            ->assertRedirect(route('admin.inbox.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
