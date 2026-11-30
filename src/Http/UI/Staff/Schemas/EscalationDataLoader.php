<?php

declare(strict_types=1);

namespace Rimba\Menu\Http\UI\Staff\Schemas;

use Illuminate\Support\Facades\Storage;

class EscalationDataLoader
{
    public function load(): array
    {
        $disk = Storage::disk('local');
        $path = 'feed/escalation.json';

        if (! $disk->exists($path)) {
            return [];
        }

        return $disk->json($path) ?? [];
    }

    public function get(string $category): array
    {
        return $this->load()[$category] ?? [];
    }
}
