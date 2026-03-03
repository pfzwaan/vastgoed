@php
    $record = $this->getRecord();
    $notes = $record->propertyNotes()->with('user')->latest()->get();
@endphp

<div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.75rem; padding: 1.25rem; height: fit-content; position: sticky; top: 1rem;">
    {{-- Header --}}
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e5e7eb;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem; color: #1e3a5f;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <h3 style="font-size: 1rem; font-weight: 700; color: #1e3a5f; margin: 0;">
            Activiteitenlog
        </h3>
        <span style="font-size: 0.75rem; color: #9ca3af; margin-left: auto;">
            {{ $notes->count() }} {{ $notes->count() === 1 ? 'notitie' : 'notities' }}
        </span>
    </div>

    {{-- Add Note Form --}}
    <div style="margin-bottom: 1rem;">
        <textarea
            wire:model="newNote"
            placeholder="Schrijf een notitie..."
            rows="3"
            style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 0.875rem; resize: vertical; font-family: inherit; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
            onfocus="this.style.borderColor='#1e3a5f'"
            onblur="this.style.borderColor='#d1d5db'"
        ></textarea>
        <button
            wire:click="addNote"
            wire:loading.attr="disabled"
            style="margin-top: 0.5rem; display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.5rem 1rem; background: #1e3a5f; color: white; border: none; border-radius: 0.5rem; font-size: 0.8125rem; font-weight: 600; cursor: pointer; transition: background 0.2s; font-family: inherit;"
            onmouseover="this.style.background='#2a4d7a'"
            onmouseout="this.style.background='#1e3a5f'"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 0.875rem; height: 0.875rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span wire:loading.remove wire:target="addNote">Toevoegen</span>
            <span wire:loading wire:target="addNote">Opslaan...</span>
        </button>
    </div>

    {{-- Notes Timeline --}}
    <div style="display: flex; flex-direction: column; gap: 0; max-height: 600px; overflow-y: auto;">
        @forelse($notes as $note)
            <div style="position: relative; padding-left: 1.5rem; padding-bottom: 1rem; {{ !$loop->last ? 'border-left: 2px solid #e5e7eb; margin-left: 0.4375rem;' : 'margin-left: 0.4375rem;' }}">
                {{-- Timeline dot --}}
                <div style="position: absolute; left: -0.3125rem; top: 0.125rem; width: 0.75rem; height: 0.75rem; background: {{ $loop->first ? '#1e3a5f' : '#d1d5db' }}; border-radius: 50%; border: 2px solid white;"></div>

                {{-- Note content --}}
                <div style="background: #f9fafb; border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #f0f0f0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.375rem;">
                        <span style="font-size: 0.75rem; font-weight: 600; color: #1e3a5f;">
                            {{ $note->user?->name ?? 'Systeem' }}
                        </span>
                        <span style="font-size: 0.6875rem; color: #9ca3af;">
                            {{ $note->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <p style="font-size: 0.8125rem; color: #374151; margin: 0; line-height: 1.5; white-space: pre-wrap;">{{ $note->body }}</p>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 2rem 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" style="width: 2.5rem; height: 2.5rem; color: #d1d5db; margin: 0 auto 0.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                </svg>
                <p style="font-size: 0.8125rem; color: #9ca3af; margin: 0;">Nog geen notities</p>
            </div>
        @endforelse
    </div>
</div>
