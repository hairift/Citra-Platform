<?php

namespace Tests\Unit;

use App\Support\CitraIcon;
use Tests\TestCase;

class CitraIconTest extends TestCase
{
    public function test_all_five_mask_pngs_exist_and_render_img(): void
    {
        foreach (CitraIcon::VALID_MASKS as $slug) {
            $path = public_path("img/masks/{$slug}.png");
            $this->assertFileExists($path, "Missing transparent PNG mask: {$slug}.png");

            $html = (string) CitraIcon::render($slug, 32);
            $this->assertStringContainsString("<img ", $html);
            $this->assertStringContainsString("/img/masks/{$slug}.png", $html);
        }

        $this->assertFileExists(public_path('img/logo-citra.png'));
        $this->assertFileExists(public_path('img/favicon-citra.png'));
    }

    public function test_icon_slugs_and_legacy_emojis_resolve_to_svg_without_emojis(): void
    {
        $inputs = ['dashboard', 'star', 'trophy', 'bell', 'clock', 'mask', '🔥', '🌟', '🏆', '🎭'];

        foreach ($inputs as $name) {
            $html = (string) CitraIcon::render($name, 20);
            $this->assertStringContainsString('<svg ', $html);
            $this->assertDoesNotMatchRegularExpression('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $html);
        }
    }
}
