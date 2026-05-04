@props(['amount' => 0, 'colorize' => false])
@php
    $value = (float) $amount;
    $class = '';
    if ($colorize) {
        if ($value > 0.0001) {
            $class = 'text-rose-600';
        } elseif ($value < -0.0001) {
            $class = 'text-emerald-600';
        }
    }
@endphp
<span @class([$class, $attributes->get('class')])>&#8377;&nbsp;{{ number_format($value, 2) }}</span>
