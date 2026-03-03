<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Document;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Livewire\Attributes\Validate;

class EditProperty extends EditRecord
{
    protected static string $resource = PropertyResource::class;

    public string $newNote = '';

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])
                    ->components([
                        Group::make([
                            $this->getFormContentComponent(),
                        ])->columnSpan(['default' => 1, 'lg' => 2]),

                        View::make('filament.resources.properties.components.notes-sidebar')
                            ->columnSpan(['default' => 1, 'lg' => 1]),
                    ]),
            ]);
    }

    public function addNote(): void
    {
        $body = trim($this->newNote);

        if (empty($body)) {
            return;
        }

        $this->record->propertyNotes()->create([
            'user_id' => auth()->id(),
            'body' => $body,
        ]);

        $this->newNote = '';
    }

    protected function afterSave(): void
    {
        $this->saveDocuments();
    }

    protected function saveDocuments(): void
    {
        $categories = [
            'documents_inspectierapport' => 'inspectierapport',
            'documents_vve' => 'vve',
            'documents_kadaster' => 'kadaster',
            'documents_gemeente_vergunning' => 'gemeente_vergunning',
            'documents_plattegrond' => 'plattegrond',
            'documents_energie_index' => 'energie_index',
            'documents_taxatierapport' => 'taxatierapport',
            'documents_hypotheekakte' => 'hypotheekakte',
            'documents_koopovereenkomst' => 'koopovereenkomst',
            'documents_fotomateriaal' => 'fotomateriaal',
        ];

        foreach ($categories as $field => $category) {
            $files = $this->data[$field] ?? [];

            // Remove documents that are no longer in the upload list
            $this->record->documents()
                ->where('category', $category)
                ->whereNotIn('file_path', $files ?: [])
                ->delete();

            if (empty($files)) continue;

            $existingPaths = $this->record->documents()
                ->where('category', $category)
                ->pluck('file_path')
                ->toArray();

            foreach ($files as $filePath) {
                if (!in_array($filePath, $existingPaths)) {
                    $this->record->documents()->create([
                        'category' => $category,
                        'file_path' => $filePath,
                        'original_filename' => basename($filePath),
                        'mime_type' => $this->getMimeType($filePath),
                    ]);
                }
            }
        }
    }

    protected function getMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return match ($extension) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };
    }
}
