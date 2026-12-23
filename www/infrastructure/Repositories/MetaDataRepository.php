<?php

declare(strict_types=1);

namespace Infrastructure\Repositories;

use Domain\Interfaces\MetaDataRepositoryInterace;
use Illuminate\Database\Eloquent\Collection;
use App\Models\MetaData;
use App\Models\ProminentMeta;
use Domain\Interfaces\PaginatableInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class MetaDataRepository implements MetaDataRepositoryInterace, PaginatableInterface
{
    public function all(): Collection
    {
        return MetaData::all();
    }

    public function find(int $id): ?MetaData
    {
        return MetaData::find($id);
    }

    public function create(array $data): MetaData
    {
        return MetaData::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $metaData = MetaData::find($id);
        if ($metaData) {
            return $metaData->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $metaData = MetaData::find($id);
        if ($metaData) {
            return $metaData->delete();
        }
        return false;
    }

    public function search(string $field, $value): Collection
    {
        return MetaData::where($field, $value)->get();
    }

    public function paginate(int $page, int $perPage): array
    {
        return MetaData::paginate($perPage, ['*'], 'page', $page)->items();
    }

    public function paginateWithLengthAware(int $page, int $perPage): LengthAwarePaginator
    {
        return MetaData::paginate($perPage, ['*'], 'page', $page);
    }

    public function metaSummary(): array
    {
        $prominent = ProminentMeta::pluck('meta_name')->flip();

        return MetaData::selectRaw('meta_name, COUNT(*) as occurrences')
            ->groupBy('meta_name')
            ->orderByDesc('occurrences')
            ->get()
            ->map(fn($row) => [
                'meta_name'   => $row->meta_name,
                'occurrences' => $row->occurrences,
                'is_prominent' => $prominent->has($row->meta_name),
            ])
            ->toArray();
    }

    public function toggleProminent(string $metaName): void
    {
        $existing = ProminentMeta::find($metaName);
        if ($existing) {
            $existing->delete();
        } else {
            ProminentMeta::create(['meta_name' => $metaName]);
        }
    }

    public function prominentMetaNames(): array
    {
        return ProminentMeta::pluck('meta_name')->toArray();
    }
}