<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Central icon & character-mask renderer.
 *
 * Replaces all decorative emojis across Blade views, controllers, seeders,
 * and notifications with crisp colored vector SVGs or transparent Cirebon
 * mask PNGs located under `public/img/masks/`.
 */
class CitraIcon
{
    public const VALID_MASKS = ['panji', 'samba', 'rumyang', 'tumenggung', 'klana'];

    /**
     * Map legacy emoji values (e.g., from pre-existing notification rows or
     * external callers) to clean semantic slugs.
     */
    private const LEGACY_EMOJI_MAP = [
        '🎭' => 'mask',
        '👹' => 'samba',
        '🌸' => 'rumyang',
        '⚔️' => 'tumenggung',
        '👺' => 'klana',
        '🌟' => 'star',
        '🎯' => 'target',
        '🏅' => 'medal',
        '🔥' => 'flame',
        '⚡' => 'bolt',
        '💪' => 'shield',
        '💯' => 'award',
        '🗺️' => 'compass',
        '👑' => 'crown',
        '⏱️' => 'clock',
        '🔔' => 'bell',
        '🎖️' => 'level_up',
        '🏆' => 'trophy',
        '📚' => 'book',
        '📋' => 'history',
        '🎵' => 'music',
        '👁️' => 'eye',
        '✨' => 'activity',
        '📐' => 'angle',
        '⚖️' => 'balance',
        '🔒' => 'lock',
        '📷' => 'camera',
        '🎬' => 'video',
        '📊' => 'chart',
        '✅' => 'check',
        '⚠️' => 'warning',
        'ℹ️' => 'info',
    ];

    /**
     * Default accent color per semantic icon slug.
     */
    private const COLORS = [
        'dashboard'   => '#E85A20',
        'practice'    => '#FF7A3D',
        'tutorial'    => '#60A5FA',
        'book'        => '#38BDF8',
        'dataset'     => '#34D399',
        'database'    => '#34D399',
        'leaderboard' => '#FBBF24',
        'trophy'      => '#FBBF24',
        'history'     => '#A78BFA',
        'clock'       => '#34D399',
        'profile'     => '#F59E0B',
        'user'        => '#F59E0B',
        'settings'    => '#94A3B8',
        'sliders'     => '#94A3B8',
        'home'        => '#F8FAFC',
        'logout'      => '#F87171',
        'bell'        => '#FBBF24',
        'flame'       => '#F97316',
        'star'        => '#FBBF24',
        'target'      => '#EF4444',
        'medal'       => '#F59E0B',
        'bolt'        => '#FACC15',
        'shield'      => '#22C55E',
        'award'       => '#A855F7',
        'compass'     => '#38BDF8',
        'crown'       => '#FBBF24',
        'level_up'    => '#34D399',
        'mask'        => '#E85A20',
        'music'       => '#FBBF24',
        'pause'       => '#E85A20',
        'play'        => '#FFFFFF',
        'stop'        => '#FFFFFF',
        'camera'      => '#F8FAFC',
        'camera_off'  => '#9CA3AF',
        'compare'     => '#60A5FA',
        'record'      => '#EF4444',
        'snapshot'    => '#38BDF8',
        'pip'         => '#A78BFA',
        'fullscreen'  => '#F8FAFC',
        'eye'         => '#38BDF8',
        'activity'    => '#E85A20',
        'angle'       => '#60A5FA',
        'balance'     => '#34D399',
        'lock'        => '#22C55E',
        'video'       => '#F97316',
        'chart'       => '#38BDF8',
        'check'       => '#22C55E',
        'warning'     => '#EAB308',
        'error'       => '#EF4444',
        'info'        => '#3B82F6',
        'menu'        => '#F8FAFC',
        'upload'      => '#34D399',
        'download'    => '#60A5FA',
        'edit'        => '#FBBF24',
        'trash'       => '#EF4444',
        'search'      => '#9CA3AF',
        'filter'      => '#E85A20',
        'chevron_r'   => '#9CA3AF',
        'chevron_l'   => '#9CA3AF',
        'close'       => '#9CA3AF',
        'speaker'     => '#38BDF8',
        'layers'      => '#A78BFA',
    ];

    public static function resolveSlug(?string $name): string
    {
        $raw = trim((string) $name);
        if ($raw === '') {
            return 'star';
        }
        if (isset(self::LEGACY_EMOJI_MAP[$raw])) {
            return self::LEGACY_EMOJI_MAP[$raw];
        }
        return strtolower($raw);
    }

    public static function isMask(?string $name): bool
    {
        return in_array(self::resolveSlug($name), self::VALID_MASKS, true);
    }

    public static function maskUrl(?string $slug): string
    {
        $clean = strtolower(trim((string) $slug));
        if (!in_array($clean, self::VALID_MASKS, true)) {
            $clean = 'panji';
        }
        return asset('img/masks/'.$clean.'.png');
    }

    public static function renderMask(
        ?string $slug,
        int $size = 32,
        string $alt = '',
        string $class = '',
        string $style = ''
    ): HtmlString {
        $clean = strtolower(trim((string) $slug));
        if (!in_array($clean, self::VALID_MASKS, true)) {
            $clean = 'panji';
        }
        $src = e(asset('img/masks/'.$clean.'.png'));
        $label = $alt !== '' ? $alt : 'Topeng '.ucfirst($clean);
        $classes = trim('citra-mask-img '.$class);
        $inline = 'object-fit:contain;display:inline-block;vertical-align:middle;flex-shrink:0;'.$style;

        return new HtmlString(
            '<img src="'.$src.'" alt="'.e($label).'" width="'.$size.'" height="'.$size.'" class="'.e($classes).'" style="'.e($inline).'">'
        );
    }

    public static function render(
        ?string $name,
        int $size = 18,
        ?string $color = null,
        string $class = '',
        string $ariaLabel = ''
    ): HtmlString {
        $slug = self::resolveSlug($name);

        if (in_array($slug, self::VALID_MASKS, true)) {
            return self::renderMask($slug, $size, $ariaLabel, $class);
        }

        $stroke = $color ?: (self::COLORS[$slug] ?? '#E85A20');
        $inner = self::svgPaths($slug, $stroke);
        $a11y = $ariaLabel !== ''
            ? 'role="img" aria-label="'.e($ariaLabel).'"'
            : 'aria-hidden="true"';

        $cls = trim('citra-svg-icon '.$class);

        return new HtmlString(
            '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.e($stroke).'" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="'.e($cls).'" style="flex-shrink:0;display:inline-block;vertical-align:middle;" '.$a11y.'>'.$inner.'</svg>'
        );
    }

    private static function svgPaths(string $slug, string $c): string
    {
        return match ($slug) {
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.8" fill="'.$c.'" fill-opacity="0.18"/><rect x="14" y="3" width="7" height="7" rx="1.8"/><rect x="14" y="14" width="7" height="7" rx="1.8" fill="'.$c.'" fill-opacity="0.18"/><rect x="3" y="14" width="7" height="7" rx="1.8"/>',
            'practice', 'camera' => '<path d="M23 7l-7 5 7 5V7z" fill="'.$c.'" fill-opacity="0.18"/><rect x="1" y="5" width="15" height="14" rx="2.5"/>',
            'camera_off' => '<path d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2m5.66 0H14a2 2 0 0 1 2 2v3.34l1 1L23 7v10"/><line x1="2" y1="2" x2="22" y2="22"/>',
            'tutorial', 'book' => '<path d="M2 4.5A2.5 2.5 0 0 1 4.5 2H11v18H4.5A2.5 2.5 0 0 0 2 22V4.5z" fill="'.$c.'" fill-opacity="0.15"/><path d="M22 4.5A2.5 2.5 0 0 0 19.5 2H13v18h6.5A2.5 2.5 0 0 1 22 22V4.5z"/>',
            'dataset', 'database' => '<ellipse cx="12" cy="5" rx="8.5" ry="3" fill="'.$c.'" fill-opacity="0.18"/><path d="M20.5 5v14c0 1.66-3.8 3-8.5 3s-8.5-1.34-8.5-3V5"/><path d="M3.5 12c0 1.66 3.8 3 8.5 3s8.5-1.34 8.5-3"/>',
            'leaderboard', 'trophy' => '<path d="M7 4h10v6a5 5 0 0 1-10 0V4z" fill="'.$c.'" fill-opacity="0.18"/><path d="M7 5H4a1.5 1.5 0 0 0-1.5 1.5v1A3.5 3.5 0 0 0 6 11h1"/><path d="M17 5h3a1.5 1.5 0 0 1 1.5 1.5v1A3.5 3.5 0 0 1 18 11h-1"/><path d="M12 15v5"/><path d="M8 20h8"/>',
            'history', 'clock' => '<circle cx="12" cy="12" r="9" fill="'.$c.'" fill-opacity="0.14"/><polyline points="12 7 12 12 15.5 14"/>',
            'profile', 'user' => '<circle cx="12" cy="8" r="4" fill="'.$c.'" fill-opacity="0.18"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>',
            'settings', 'sliders' => '<circle cx="12" cy="12" r="3" fill="'.$c.'" fill-opacity="0.20"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1 1.4 1.09H21a2 2 0 1 1 0 4h-.09c-.63.09-1.14.49-1.51 1.91z"/>',
            'home' => '<path d="M3 10.5L12 3l9 7.5V20a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20v-9.5z" fill="'.$c.'" fill-opacity="0.14"/><polyline points="9 21.5 9 13 15 13 15 21.5"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
            'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" fill="'.$c.'" fill-opacity="0.16"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            'flame' => '<path d="M12 2.5c1 3.2-1.5 5-2 7-.4 1.6.5 3.3 2 3.5 1.8.2 3-1.4 2.5-3.4-.2-.8-.6-1.5-1-2.1 2.6 1.2 4.5 4 4.5 7A6 6 0 0 1 6 14.5c0-4.2 3.3-7.6 6-12z" fill="'.$c.'" fill-opacity="0.22"/>',
            'star' => '<polygon points="12 2.5 14.9 8.4 21.4 9.3 16.7 13.9 17.8 20.4 12 17.3 6.2 20.4 7.3 13.9 2.6 9.3 9.1 8.4 12 2.5" fill="'.$c.'" fill-opacity="0.22"/>',
            'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5" fill="'.$c.'" fill-opacity="0.18"/><circle cx="12" cy="12" r="1.5" fill="'.$c.'"/>',
            'medal' => '<circle cx="12" cy="14" r="6" fill="'.$c.'" fill-opacity="0.20"/><path d="M8.5 8.5L6.5 3h11l-2 5.5"/><path d="M12 11.5v2.5l1.5 1"/>',
            'bolt' => '<polygon points="13 2 4 14 11 14 10 22 20 10 13 10 13 2" fill="'.$c.'" fill-opacity="0.24"/>',
            'shield' => '<path d="M12 2.5L4.5 5.8v5.7c0 5.1 3.2 9.4 7.5 10.5 4.3-1.1 7.5-5.4 7.5-10.5V5.8L12 2.5z" fill="'.$c.'" fill-opacity="0.18"/><polyline points="9 12.2 11 14.2 15.5 9.7"/>',
            'award', 'level_up' => '<circle cx="12" cy="9" r="6" fill="'.$c.'" fill-opacity="0.20"/><path d="M8.5 14.2L7 22l5-2.5L17 22l-1.5-7.8"/>',
            'compass' => '<circle cx="12" cy="12" r="9" fill="'.$c.'" fill-opacity="0.14"/><polygon points="15.8 8.2 13.6 13.6 8.2 15.8 10.4 10.4 15.8 8.2" fill="'.$c.'" fill-opacity="0.35"/>',
            'crown' => '<path d="M3 18h18l-1.5-9.5L15 13 12 6 9 13l-4.5-4.5L3 18z" fill="'.$c.'" fill-opacity="0.22"/><line x1="4" y1="21" x2="20" y2="21"/>',
            'mask' => '<path d="M4.5 5.5C4.5 4 8 3 12 3s7.5 1 7.5 2.5v5.5c0 5.5-3.4 9.5-7.5 10.5C7.9 20.5 4.5 16.5 4.5 11V5.5z" fill="'.$c.'" fill-opacity="0.16"/><path d="M8 10.5c1-.7 2-.7 3 0"/><path d="M13 10.5c1-.7 2-.7 3 0"/><path d="M9 15.5c1 .9 2 1.2 3 1.2s2-.3 3-1.2"/>',
            'music' => '<path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5" fill="'.$c.'" fill-opacity="0.24"/><circle cx="17.5" cy="16" r="2.5" fill="'.$c.'" fill-opacity="0.24"/>',
            'pause' => '<rect x="6" y="4" width="4" height="16" rx="1" fill="'.$c.'" fill-opacity="0.25"/><rect x="14" y="4" width="4" height="16" rx="1" fill="'.$c.'" fill-opacity="0.25"/>',
            'play' => '<polygon points="6 4 20 12 6 20 6 4" fill="'.$c.'" fill-opacity="0.9"/>',
            'stop' => '<rect x="5" y="5" width="14" height="14" rx="2" fill="'.$c.'" fill-opacity="0.9"/>',
            'compare' => '<rect x="3" y="4" width="18" height="16" rx="2"/><line x1="12" y1="4" x2="12" y2="20"/>',
            'record' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.5" fill="'.$c.'"/>',
            'snapshot' => '<path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h2l1.5-2h4l1.5 2h2A2.5 2.5 0 0 1 20 8.5v9A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-9z"/><circle cx="12" cy="12.5" r="3.2" fill="'.$c.'" fill-opacity="0.22"/>',
            'pip' => '<rect x="3" y="4" width="18" height="15" rx="2"/><rect x="12" y="11" width="7" height="6" rx="1.2" fill="'.$c.'" fill-opacity="0.32"/>',
            'fullscreen' => '<polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/>',
            'eye' => '<path d="M2 12s3.8-6.5 10-6.5S22 12 22 12s-3.8 6.5-10 6.5S2 12 2 12z" fill="'.$c.'" fill-opacity="0.14"/><circle cx="12" cy="12" r="3"/>',
            'activity' => '<polyline points="22 12 18 12 15 20 9 4 6 12 2 12"/>',
            'angle' => '<path d="M4 19h16"/><path d="M4 19L16 5"/><path d="M10.5 19a6.5 6.5 0 0 0-2-4.6"/>',
            'balance' => '<line x1="12" y1="3" x2="12" y2="20"/><line x1="6" y1="20" x2="18" y2="20"/><line x1="4" y1="8" x2="20" y2="8"/><path d="M4 8l2.5 5h-5L4 8z" fill="'.$c.'" fill-opacity="0.18"/><path d="M20 8l2.5 5h-5L20 8z" fill="'.$c.'" fill-opacity="0.18"/>',
            'lock' => '<rect x="5" y="11" width="14" height="10" rx="2.2" fill="'.$c.'" fill-opacity="0.18"/><path d="M8 11V7.5a4 4 0 0 1 8 0V11"/>',
            'video' => '<rect x="2" y="5" width="20" height="14" rx="2.5" fill="'.$c.'" fill-opacity="0.14"/><polygon points="10 9 16 12 10 15 10 9" fill="'.$c.'"/>',
            'chart' => '<line x1="4" y1="20" x2="20" y2="20"/><rect x="6" y="12" width="3" height="8" rx="0.8" fill="'.$c.'" fill-opacity="0.25"/><rect x="11" y="7" width="3" height="13" rx="0.8" fill="'.$c.'" fill-opacity="0.25"/><rect x="16" y="4" width="3" height="16" rx="0.8" fill="'.$c.'" fill-opacity="0.25"/>',
            'check' => '<circle cx="12" cy="12" r="9" fill="'.$c.'" fill-opacity="0.16"/><polyline points="8.5 12.2 11 14.7 15.8 9.5"/>',
            'warning' => '<path d="M10.3 3.8L2.2 18a1.9 1.9 0 0 0 1.6 2.9h16.4a1.9 1.9 0 0 0 1.6-2.9L13.7 3.8a1.9 1.9 0 0 0-3.4 0z" fill="'.$c.'" fill-opacity="0.16"/><line x1="12" y1="9.5" x2="12" y2="13.5"/><circle cx="12" cy="17" r="0.6" fill="'.$c.'"/>',
            'error' => '<circle cx="12" cy="12" r="9" fill="'.$c.'" fill-opacity="0.16"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
            'info' => '<circle cx="12" cy="12" r="9" fill="'.$c.'" fill-opacity="0.16"/><line x1="12" y1="11" x2="12" y2="16.5"/><circle cx="12" cy="7.5" r="0.6" fill="'.$c.'"/>',
            'menu' => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/>',
            'upload' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
            'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
            'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4L16.5 3.5z" fill="'.$c.'" fill-opacity="0.15"/>',
            'trash' => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
            'search' => '<circle cx="11" cy="11" r="7" fill="'.$c.'" fill-opacity="0.12"/><line x1="20" y1="20" x2="16" y2="16"/>',
            'filter' => '<polygon points="22 3 2 3 10 12.5 10 19 14 21 14 12.5 22 3" fill="'.$c.'" fill-opacity="0.16"/>',
            'chevron_r' => '<polyline points="9 18 15 12 9 6"/>',
            'chevron_l' => '<polyline points="15 18 9 12 15 6"/>',
            'close' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
            'speaker' => '<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="'.$c.'" fill-opacity="0.20"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/>',
            'layers' => '<polygon points="12 2 2 7 12 12 22 7 12 2" fill="'.$c.'" fill-opacity="0.18"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/>',
            default => '<circle cx="12" cy="12" r="8" fill="'.$c.'" fill-opacity="0.18"/>',
        };
    }
}
