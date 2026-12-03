{{-- Small shared behaviours available on every authenticated page. --}}
<script>
(function () {
    const LEGACY_MAP = {
        '🎭': 'mask', '👹': 'samba', '🌸': 'rumyang', '⚔️': 'tumenggung', '👺': 'klana',
        '🌟': 'star', '🎯': 'target', '🏅': 'medal', '🔥': 'flame', '⚡': 'bolt',
        '💪': 'shield', '💯': 'award', '🗺️': 'compass', '👑': 'crown', '⏱️': 'clock',
        '🔔': 'bell', '🎖️': 'level_up', '🏆': 'trophy', '📚': 'book', '📋': 'history',
        '🎵': 'music', '👁️': 'eye', '✨': 'activity', '📷': 'camera', '✅': 'check',
        '⚠️': 'warning', 'ℹ️': 'info'
    };

    const ICON_COLORS = {
        bell: '#FBBF24', star: '#FBBF24', target: '#EF4444', medal: '#F59E0B',
        flame: '#F97316', bolt: '#FACC15', shield: '#22C55E', award: '#A855F7',
        compass: '#38BDF8', crown: '#FBBF24', clock: '#34D399', level_up: '#34D399',
        trophy: '#FBBF24', book: '#38BDF8', history: '#A78BFA', mask: '#E85A20',
        music: '#FBBF24', pause: '#E85A20', play: '#FFFFFF', stop: '#FFFFFF',
        camera: '#F8FAFC', camera_off: '#9CA3AF', compare: '#60A5FA',
        record: '#EF4444', snapshot: '#38BDF8', pip: '#A78BFA', fullscreen: '#F8FAFC',
        eye: '#38BDF8', activity: '#E85A20', check: '#22C55E', warning: '#EAB308',
        error: '#EF4444', info: '#3B82F6', lock: '#22C55E'
    };

    const MASKS = ['panji', 'samba', 'rumyang', 'tumenggung', 'klana'];
    const MASK_BASE = @json(asset('img/masks'));

    window.citraEsc = function (val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    };

    window.citraMaskHtml = function (slug, size = 28, alt = '') {
        const clean = MASKS.includes(String(slug || '').toLowerCase()) ? String(slug).toLowerCase() : 'panji';
        const label = alt || ('Topeng ' + clean.charAt(0).toUpperCase() + clean.slice(1));
        return '<img src="' + MASK_BASE + '/' + clean + '.png" alt="' + window.citraEsc(label) + '" width="' + size + '" height="' + size + '" style="object-fit:contain;display:inline-block;vertical-align:middle;flex-shrink:0;">';
    };

    window.citraIconSvg = function (name, size = 18, colorOverride = null) {
        const raw = String(name || 'star').trim();
        const slug = (LEGACY_MAP[raw] || raw).toLowerCase();
        if (MASKS.includes(slug)) {
            return window.citraMaskHtml(slug, size);
        }
        const c = colorOverride || ICON_COLORS[slug] || '#E85A20';
        const paths = {
            bell: `<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" fill="${c}" fill-opacity="0.16"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>`,
            star: `<polygon points="12 2.5 14.9 8.4 21.4 9.3 16.7 13.9 17.8 20.4 12 17.3 6.2 20.4 7.3 13.9 2.6 9.3 9.1 8.4 12 2.5" fill="${c}" fill-opacity="0.22"/>`,
            target: `<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5" fill="${c}" fill-opacity="0.18"/><circle cx="12" cy="12" r="1.5" fill="${c}"/>`,
            medal: `<circle cx="12" cy="14" r="6" fill="${c}" fill-opacity="0.20"/><path d="M8.5 8.5L6.5 3h11l-2 5.5"/><path d="M12 11.5v2.5l1.5 1"/>`,
            flame: `<path d="M12 2.5c1 3.2-1.5 5-2 7-.4 1.6.5 3.3 2 3.5 1.8.2 3-1.4 2.5-3.4-.2-.8-.6-1.5-1-2.1 2.6 1.2 4.5 4 4.5 7A6 6 0 0 1 6 14.5c0-4.2 3.3-7.6 6-12z" fill="${c}" fill-opacity="0.22"/>`,
            bolt: `<polygon points="13 2 4 14 11 14 10 22 20 10 13 10 13 2" fill="${c}" fill-opacity="0.24"/>`,
            shield: `<path d="M12 2.5L4.5 5.8v5.7c0 5.1 3.2 9.4 7.5 10.5 4.3-1.1 7.5-5.4 7.5-10.5V5.8L12 2.5z" fill="${c}" fill-opacity="0.18"/><polyline points="9 12.2 11 14.2 15.5 9.7"/>`,
            award: `<circle cx="12" cy="9" r="6" fill="${c}" fill-opacity="0.20"/><path d="M8.5 14.2L7 22l5-2.5L17 22l-1.5-7.8"/>`,
            level_up: `<circle cx="12" cy="9" r="6" fill="${c}" fill-opacity="0.20"/><path d="M8.5 14.2L7 22l5-2.5L17 22l-1.5-7.8"/>`,
            compass: `<circle cx="12" cy="12" r="9" fill="${c}" fill-opacity="0.14"/><polygon points="15.8 8.2 13.6 13.6 8.2 15.8 10.4 10.4 15.8 8.2" fill="${c}" fill-opacity="0.35"/>`,
            crown: `<path d="M3 18h18l-1.5-9.5L15 13 12 6 9 13l-4.5-4.5L3 18z" fill="${c}" fill-opacity="0.22"/><line x1="4" y1="21" x2="20" y2="21"/>`,
            clock: `<circle cx="12" cy="12" r="9" fill="${c}" fill-opacity="0.14"/><polyline points="12 7 12 12 15.5 14"/>`,
            trophy: `<path d="M7 4h10v6a5 5 0 0 1-10 0V4z" fill="${c}" fill-opacity="0.18"/><path d="M7 5H4a1.5 1.5 0 0 0-1.5 1.5v1A3.5 3.5 0 0 0 6 11h1"/><path d="M17 5h3a1.5 1.5 0 0 1 1.5 1.5v1A3.5 3.5 0 0 1 18 11h-1"/><path d="M12 15v5"/><path d="M8 20h8"/>`,
            mask: `<path d="M4.5 5.5C4.5 4 8 3 12 3s7.5 1 7.5 2.5v5.5c0 5.5-3.4 9.5-7.5 10.5C7.9 20.5 4.5 16.5 4.5 11V5.5z" fill="${c}" fill-opacity="0.16"/><path d="M8 10.5c1-.7 2-.7 3 0"/><path d="M13 10.5c1-.7 2-.7 3 0"/><path d="M9 15.5c1 .9 2 1.2 3 1.2s2-.3 3-1.2"/>`,
            music: `<path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5" fill="${c}" fill-opacity="0.24"/><circle cx="17.5" cy="16" r="2.5" fill="${c}" fill-opacity="0.24"/>`,
            pause: `<rect x="6" y="4" width="4" height="16" rx="1" fill="${c}" fill-opacity="0.25"/><rect x="14" y="4" width="4" height="16" rx="1" fill="${c}" fill-opacity="0.25"/>`,
            play: `<polygon points="6 4 20 12 6 20 6 4" fill="${c}" fill-opacity="0.9"/>`,
            stop: `<rect x="5" y="5" width="14" height="14" rx="2" fill="${c}" fill-opacity="0.9"/>`,
            camera: `<path d="M23 7l-7 5 7 5V7z" fill="${c}" fill-opacity="0.18"/><rect x="1" y="5" width="15" height="14" rx="2.5"/>`,
            camera_off: `<path d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2m5.66 0H14a2 2 0 0 1 2 2v3.34l1 1L23 7v10"/><line x1="2" y1="2" x2="22" y2="22"/>`,
            check: `<circle cx="12" cy="12" r="9" fill="${c}" fill-opacity="0.16"/><polyline points="8.5 12.2 11 14.7 15.8 9.5"/>`,
            warning: `<path d="M10.3 3.8L2.2 18a1.9 1.9 0 0 0 1.6 2.9h16.4a1.9 1.9 0 0 0 1.6-2.9L13.7 3.8a1.9 1.9 0 0 0-3.4 0z" fill="${c}" fill-opacity="0.16"/><line x1="12" y1="9.5" x2="12" y2="13.5"/><circle cx="12" cy="17" r="0.6" fill="${c}"/>`,
            error: `<circle cx="12" cy="12" r="9" fill="${c}" fill-opacity="0.16"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>`,
            info: `<circle cx="12" cy="12" r="9" fill="${c}" fill-opacity="0.16"/><line x1="12" y1="11" x2="12" y2="16.5"/><circle cx="12" cy="7.5" r="0.6" fill="${c}"/>`,
            activity: `<polyline points="22 12 18 12 15 20 9 4 6 12 2 12"/>`,
            lock: `<rect x="5" y="11" width="14" height="10" rx="2.2" fill="${c}" fill-opacity="0.18"/><path d="M8 11V7.5a4 4 0 0 1 8 0V11"/>`
        };
        const body = paths[slug] || `<circle cx="12" cy="12" r="8" fill="${c}" fill-opacity="0.18"/>`;
        return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${c}" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;display:inline-block;vertical-align:middle;" aria-hidden="true">${body}</svg>`;
    };

    function initBehaviors() {
        /* Auto-dismiss flash alerts (validation errors stay put - the user needs
           to read those while fixing the form). */
        document.querySelectorAll('.alert-success, .alert-info').forEach((alert) => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-8px)';
                setTimeout(() => alert.remove(), 450);
            }, 5000);
        });

        /* Confirm before submitting anything marked data-confirm. */
        document.querySelectorAll('[data-confirm]').forEach((el) => {
            el.addEventListener('submit', (e) => {
                if (!window.confirm(el.dataset.confirm)) e.preventDefault();
            });
            el.addEventListener('click', (e) => {
                if (el.tagName !== 'FORM' && !window.confirm(el.dataset.confirm)) e.preventDefault();
            });
        });

        /* Auto-submit filter forms when a select changes, so filters work without
           a separate "Terapkan" button. */
        document.querySelectorAll('[data-auto-submit]').forEach((el) => {
            el.addEventListener('change', () => el.closest('form')?.submit());
        });

        /* Animate progress bars and chart bars into place on first paint. */
        requestAnimationFrame(() => {
            document.querySelectorAll('[data-width]').forEach((el) => {
                el.style.width = el.dataset.width + '%';
            });
            document.querySelectorAll('[data-height]').forEach((el) => {
                el.style.height = el.dataset.height + '%';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBehaviors);
    } else {
        initBehaviors();
    }
})();
</script>
