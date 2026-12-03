@props([
    'slug' => 'panji',
    'size' => 32,
    'alt' => '',
])
{!! \App\Support\CitraIcon::renderMask($slug, (int) $size, $alt, $attributes->get('class', ''), $attributes->get('style', '')) !!}
