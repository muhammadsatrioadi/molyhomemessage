@php
    $brandPrimary = config('moly.brand.primary', 'MOLLY');
$brandSecondary = config('moly.brand.secondary', 'PENANG');
@endphp
<img src="{{ versioned_asset('assets/images/LOGO.png') }}" alt="HOME MASSAGE PENANG logo" class="brand-logo-img">
<span class="brand-text-wrapper">
    <span class="brand-primary font-display">{{ $brandPrimary }}</span>
    <span class="brand-secondary">{{ $brandSecondary }}</span>
</span>
