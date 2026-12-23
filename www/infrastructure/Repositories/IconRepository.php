<?php

declare(strict_types=1);

namespace Infrastructure\Repositories;

use App\Models\Icon;
use Illuminate\Support\Facades\Storage;

class IconRepository
{
    public function all(): array
    {
        return Icon::orderBy('name')->get()->map(fn($icon) => [
            'id'       => $icon->id,
            'name'     => $icon->name,
            'filename' => $icon->filename,
            'url'      => Storage::url('icons/' . $icon->filename),
        ])->toArray();
    }

    public function store(string $name, \Illuminate\Http\UploadedFile $file): Icon
    {
        $filename = $file->store('icons', 'public');
        $filename = basename($filename);

        return Icon::create(['name' => $name, 'filename' => $filename]);
    }

    public function delete(int $id): void
    {
        $icon = Icon::findOrFail($id);
        Storage::disk('public')->delete('icons/' . $icon->filename);
        $icon->delete();
    }
}
