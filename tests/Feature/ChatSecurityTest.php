<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ChatAssistantService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_page_escapes_history_and_uses_text_content(): void
    {
        $user = User::factory()->create();
        $user->chats()->create([
            'message' => '<script>alert(1)</script>',
            'reply' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->actingAs($user)->get('/chat');

        $response->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $response->assertSee('msgDiv.textContent = text', false);
        $response->assertDontSee('msgDiv.innerHTML = text', false);
    }

    public function test_chat_send_requires_authentication(): void
    {
        $this->postJson('/chat/send', ['message' => 'Hello'])->assertUnauthorized();
    }

    public function test_chat_send_validates_message_and_coordinates(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/chat/send', ['message' => ''])
            ->assertUnprocessable();

        $this->actingAs($user)
            ->postJson('/chat/send', [
                'message' => 'Hello',
                'lat' => 120,
                'lng' => 24,
            ])
            ->assertUnprocessable();
    }

    public function test_chat_send_uses_assistant_service(): void
    {
        $user = User::factory()->create();

        $this->mock(ChatAssistantService::class, function ($mock) {
            $mock->shouldReceive('processMessage')
                ->once()
                ->andReturn('Added milk to your shopping list.');
        });

        $this->actingAs($user)
            ->postJson('/chat/send', ['message' => 'Add milk to my shopping list'])
            ->assertOk()
            ->assertJson(['reply' => 'Added milk to your shopping list.']);

        $this->assertDatabaseHas('chats', [
            'user_id' => $user->id,
            'message' => 'Add milk to my shopping list',
        ]);
    }
}
