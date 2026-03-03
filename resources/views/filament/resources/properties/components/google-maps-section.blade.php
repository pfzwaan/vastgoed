@php
    $record = $getRecord();
@endphp

@if($record)
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        {{-- Google Maps Link --}}
        <a
            href="{{ $record->google_maps_url }}"
            target="_blank"
            rel="noopener noreferrer"
            style="display: inline-flex; align-items: center; gap: 0.5rem; color: #1e3a5f; font-size: 0.875rem; font-weight: 500; text-decoration: none; padding: 0.5rem 0.75rem; background: #f0f4f8; border-radius: 0.5rem; border: 1px solid #d1dbe6; transition: all 0.2s; width: fit-content;"
            onmouseover="this.style.background='#e1e9f0'; this.style.borderColor='#1e3a5f'"
            onmouseout="this.style.background='#f0f4f8'; this.style.borderColor='#d1dbe6'"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            Bekijk op Google Maps
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 0.875rem; height: 0.875rem; opacity: 0.5;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
        </a>

        {{-- Google Maps Embed --}}
        <div style="border-radius: 0.5rem; overflow: hidden; border: 1px solid #e5e7eb;">
            <iframe
                src="https://maps.google.com/maps?q={{ urlencode($record->full_address) }}&t=&z=16&ie=UTF8&iwloc=&output=embed"
                style="width: 100%; height: 250px; border: 0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </div>
@endif
