<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitraPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_without_legacy_slop(): void
    {
        foreach (['/', '/about', '/login', '/register'] as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $body = $res->getContent();
            $this->assertStringContainsString('logo-citra.png', $body);
            $this->assertStringNotContainsString('<div class="logo-icon">C</div>', $body);
            $this->assertStringNotContainsString("\u{2014}", $body, "Found em dash on {$uri}");
            $this->assertDoesNotMatchRegularExpression('/href="#"/', $body, "Found dead # link on {$uri}");
        }
    }

    public function test_authenticated_pages_render_cleanly(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $routes = ['/dashboard', '/practice', '/tutorial', '/dataset', '/leaderboard', '/history', '/profile', '/settings'];
        foreach ($routes as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200, "Route {$uri} failed");
            $body = $res->getContent();
            $this->assertStringContainsString('logo-citra.png', $body);
            $this->assertStringNotContainsString('sidebar-logo-icon">C<', $body);
            $this->assertStringNotContainsString('border-left: 3px', $body);
        }
    }

    public function test_practice_short_session_discard_and_abort(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $start = $this->postJson('/practice/start', ['karakter' => 'panji']);
        $start->assertStatus(200)->assertJson(['success' => true]);
        $sessionId = $start->json('session_id');

        $abort = $this->postJson('/practice/abort', [
            'session_id' => $sessionId,
            'ai_session_id' => $start->json('ai_session_id'),
        ]);
        $abort->assertStatus(200)->assertJson(['success' => true]);

        $start2 = $this->postJson('/practice/start', ['karakter' => 'klana']);
        $discard = $this->postJson('/practice/end', [
            'session_id' => $start2->json('session_id'),
            'ai_session_id' => $start2->json('ai_session_id'),
            'wiraga_score' => 80,
            'wirama_score' => 75,
            'wirasa_score' => 78,
            'duration' => 3,
        ]);
        $discard->assertStatus(422)->assertJson(['discarded' => true]);

        $start3 = $this->postJson('/practice/start', ['karakter' => 'samba']);
        $complete = $this->postJson('/practice/end', [
            'session_id' => $start3->json('session_id'),
            'ai_session_id' => $start3->json('ai_session_id'),
            'wiraga_score' => 84,
            'wirama_score' => 80,
            'wirasa_score' => 82,
            'duration' => 15,
            'frames_analyzed' => 120,
            'correct_frames' => 96,
            'best_streak' => 12,
        ]);
        $complete->assertStatus(200)->assertJson(['success' => true]);
    }
}
