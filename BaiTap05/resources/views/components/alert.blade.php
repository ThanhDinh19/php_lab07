@props(['type' => 'success', 'title' => 'Thông báo'])

@php
$bgColor = $type==='success' ? '#ECFDF5' : '#FEF3C7';
$textColor = $type==='success' ? '#065F46' : '#92400E';
@endphp
<div class="alert {{ $type==='success' ? 'alert-success' : 'alert-error' }}">
    <strong>{{ $title }}:</strong> {{ $slot }}
</div>
