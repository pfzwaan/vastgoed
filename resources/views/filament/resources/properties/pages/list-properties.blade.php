<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
        @forelse($this->getGroupedProperties() as $locationName => $properties)
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e5e7eb;">
                    <x-filament::icon
                        icon="heroicon-o-map-pin"
                        style="width: 1.5rem; height: 1.5rem; color: #1e3a5f;"
                    />
                    <h2 style="font-size: 1.25rem; font-weight: 700; margin: 0; color: #1e3a5f;">
                        {{ $locationName }}
                    </h2>
                    <span style="font-size: 0.875rem; font-weight: 400; color: #9ca3af; margin-left: 0.25rem;">
                        ({{ count($properties) }} {{ count($properties) === 1 ? 'pand' : 'panden' }})
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
                    @foreach($properties as $property)
                        <a
                            href="{{ \App\Filament\Resources\Properties\PropertyResource::getUrl('edit', ['record' => $property['id']]) }}"
                            style="display: block; border-radius: 0.75rem; border: 1px solid #e5e7eb; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; text-decoration: none; color: inherit; transition: all 0.2s;{{ $property['status'] === 'uit_beheer' ? ' opacity: 0.45; filter: grayscale(100%);' : '' }}"
                            onmouseover="this.style.boxShadow='0 8px 16px rgba(0,0,0,0.12)'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)'; this.style.transform='translateY(0)'"
                        >
                            {{-- Cover Photo --}}
                            <div style="aspect-ratio: 16/10; background: #f0f1f3; overflow: hidden; position: relative;">
                                @if($property['cover_photo'])
                                    <img
                                        src="{{ Storage::url($property['cover_photo']) }}"
                                        alt="{{ $property['street'] }} {{ $property['house_number'] }}"
                                        style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;"
                                        onmouseover="this.style.transform='scale(1.05)'"
                                        onmouseout="this.style.transform='scale(1)'"
                                    />
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);">
                                        <x-filament::icon
                                            icon="heroicon-o-home-modern"
                                            style="width: 3.5rem; height: 3.5rem; color: #c4cad3;"
                                        />
                                    </div>
                                @endif

                                {{-- Status badge overlay --}}
                                @if($property['status'] === 'uit_beheer')
                                    <div style="position: absolute; top: 0.5rem; right: 0.5rem; background: rgba(107,114,128,0.9); color: white; padding: 0.2rem 0.6rem; border-radius: 0.375rem; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.025em;">
                                        UIT BEHEER
                                    </div>
                                @endif
                            </div>

                            {{-- Card Content --}}
                            <div style="padding: 1rem 1.25rem;">
                                <div style="display: flex; align-items: baseline; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <span style="font-size: 0.8rem; font-family: ui-monospace, SFMono-Regular, monospace; color: #1e3a5f; font-weight: 700;">
                                        {{ $property['unique_id'] }}
                                    </span>
                                    <span style="font-size: 0.8rem; font-weight: 600; color: #1e3a5f;">
                                        {{ $property['street'] }} {{ $property['house_number'] }}
                                    </span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 0.75rem; color: #6b7280;">
                                        {{ ucfirst($property['property_type'] ?? '') }}
                                    </span>
                                    <span style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span
                                            title="Bekijk op Google Maps"
                                            style="color: #9ca3af; transition: color 0.2s; cursor: pointer; display: inline-flex;"
                                            onmouseover="this.style.color='#1e3a5f'"
                                            onmouseout="this.style.color='#9ca3af'"
                                            onclick="event.stopPropagation(); event.preventDefault(); window.open('https://www.google.com/maps/search/?api=1&query={{ urlencode(($property['street'] ?? '') . ' ' . ($property['house_number'] ?? '') . ', ' . ($property['postcode'] ?? '') . ' ' . ($property['city'] ?? '')) }}', '_blank');"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                            </svg>
                                        </span>
                                        <span style="font-size: 0.7rem; color: #9ca3af;">
                                            {{ $property['postcode'] }} {{ $property['city'] }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 4rem 0;">
                <x-filament::icon
                    icon="heroicon-o-home-modern"
                    style="width: 4rem; height: 4rem; color: #d1d5db; margin: 0 auto 1rem;"
                />
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #374151; margin: 0 0 0.5rem 0;">Geen panden gevonden</h3>
                <p style="color: #6b7280; margin: 0;">Voeg een nieuw pand toe om te beginnen.</p>
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
