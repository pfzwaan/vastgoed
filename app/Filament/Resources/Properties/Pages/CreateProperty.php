<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Document;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateProperty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    protected function afterCreate(): void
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
