<x-filament-widgets::widget>
    <div style="background: white; border-radius: 0.75rem; border: 1px solid #e5e7eb; padding: 1.5rem; height: 100%;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem; color: #1e3a5f;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            <h3 style="font-size: 1rem; font-weight: 700; color: #1e3a5f; margin: 0;">Panden per locatie</h3>
        </div>

        @if($locations->isEmpty())
            <p style="color: #9ca3af; font-size: 0.875rem; text-align: center; padding: 2rem 0;">Nog geen locaties</p>
        @else
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach($locations as $location)
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.375rem;">
                                <span style="font-size: 0.875rem; font-weight: 600; color: #374151;">{{ $location->name }}</span>
                                <span style="font-size: 0.8125rem; font-weight: 700; color: #1e3a5f;">{{ $location->properties_count }}</span>
                            </div>
                            {{-- Progress bar --}}
                            @php
                                $maxCount = $locations->max('properties_count') ?: 1;
                                $percentage = ($location->properties_count / $maxCount) * 100;
                                $inBeheerPct = $location->properties_count > 0 ? ($location->in_beheer_count / $location->properties_count) * 100 : 0;
                            @endphp
                            <div style="height: 0.5rem; background: #f3f4f6; border-radius: 0.25rem; overflow: hidden; position: relative;">
                                <div style="position: absolute; top: 0; left: 0; height: 100%; width: {{ $percentage }}%; border-radius: 0.25rem; overflow: hidden; display: flex;">
                                    <div style="width: {{ $inBeheerPct }}%; background: #1e3a5f; height: 100%;"></div>
                                    <div style="width: {{ 100 - $inBeheerPct }}%; background: #d1d5db; height: 100%;"></div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 0.75rem; margin-top: 0.25rem;">
                                <span style="font-size: 0.6875rem; color: #6b7280;">{{ $location->in_beheer_count }} in beheer</span>
                                @if($location->uit_beheer_count > 0)
                                    <span style="font-size: 0.6875rem; color: #9ca3af;">{{ $location->uit_beheer_count }} uit beheer</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Legend --}}
            <div style="display: flex; gap: 1rem; margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid #f3f4f6;">
                <div style="display: flex; align-items: center; gap: 0.375rem;">
                    <div style="width: 0.625rem; height: 0.625rem; border-radius: 0.125rem; background: #1e3a5f;"></div>
                    <span style="font-size: 0.6875rem; color: #6b7280;">In beheer</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.375rem;">
                    <div style="width: 0.625rem; height: 0.625rem; border-radius: 0.125rem; background: #d1d5db;"></div>
                    <span style="font-size: 0.6875rem; color: #6b7280;">Uit beheer</span>
                </div>
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
