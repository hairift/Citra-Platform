@props([
    'name' => 'star',
    'size' => 18,
    'color' => null,
    'label' => '',
])
{!! \App\Support\CitraIcon::render($name, (int) $size, $color, $attributes->get('class', ''), $label) !!}
