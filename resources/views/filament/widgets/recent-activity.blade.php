<x-filament-widgets::widget>
    <div style="background: white; border-radius: 0.75rem; border: 1px solid #e5e7eb; padding: 1.5rem; height: 100%;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem; color: #1e3a5f;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <h3 style="font-size: 1rem; font-weight: 700; color: #1e3a5f; margin: 0;">Recente activiteit</h3>
        </div>

        @if($recentNotes->isEmpty())
            <div style="text-align: center; padding: 2rem 0;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" style="width: 2.5rem; height: 2.5rem; color: #d1d5db; margin: 0 auto 0.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
                <p style="font-size: 0.875rem; color: #9ca3af; margin: 0;">Nog geen activiteit</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 0;">
                @foreach($recentNotes as $note)
                    <div style="position: relative; padding-left: 1.5rem; padding-bottom: {{ $loop->last ? '0' : '0.75rem' }}; {{ !$loop->last ? 'border-left: 2px solid #e5e7eb; margin-left: 0.4375rem;' : 'margin-left: 0.4375rem;' }}">
                        {{-- Timeline dot --}}
                        <div style="position: absolute; left: -0.3125rem; top: 0.125rem; width: 0.75rem; height: 0.75rem; background: {{ $loop->first ? '#1e3a5f' : '#d1d5db' }}; border-radius: 50%; border: 2px solid white;"></div>

                        <div style="display: flex; align-items: baseline; gap: 0.375rem; margin-bottom: 0.125rem;">
                            <span style="font-size: 0.75rem; font-weight: 600; color: #1e3a5f;">{{ $note->user?->name ?? 'Systeem' }}</span>
                            <span style="font-size: 0.625rem; color: #9ca3af;">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <a
                            href="{{ \App\Filament\Resources\Properties\PropertyResource::getUrl('edit', ['record' => $note->property_id]) }}"
                            style="font-size: 0.6875rem; color: #6b7280; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 0.75rem; height: 0.75rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                            {{ $note->property?->unique_id }} - {{ $note->property?->street }} {{ $note->property?->house_number }}
                        </a>
                        <p style="font-size: 0.8125rem; color: #374151; margin: 0.25rem 0 0; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $note->body }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
