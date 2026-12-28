@php
    $order = $getRecord();
    $address = $order?->address;
@endphp

@if($address)
    <div style="font-size: 13px; line-height: 1.6;">
        <div style="font-weight: 700; margin-bottom: 4px;">{{ $address->recipient_name }}</div>
        <div style="color: #a1a1aa;">{{ $address->street_address }}</div>
        @if($address->apartment_suite)
            <div style="color: #a1a1aa;">{{ $address->apartment_suite }}</div>
        @endif
        <div style="color: #a1a1aa;">
            {{ $address->city }}, {{ $address->state }} - <strong style="color: inherit;">{{ $address->postal_code }}</strong>
        </div>
        <div style="color: #a1a1aa;">{{ $address->country }}</div>
        <div style="margin-top: 8px; font-size: 12px; color: #a1a1aa;">
            Phone: <strong style="color: inherit;">{{ $address->phone }}</strong>
        </div>
    </div>
@else
    <div style="font-size: 12px; color: #a1a1aa;">No shipping address recorded.</div>
@endif
