<?php

declare(strict_types=1);

namespace Infrastructure\Repositories;

use Domain\Interfaces\MetaDataRepositoryInterace;
use Illuminate\Database\Eloquent\Collection;
use App\Models\MetaData;
use App\Models\MetaSetting;
use App\Models\MetaTerm;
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
        $settings  = MetaSetting::all()->keyBy('meta_name');

        return MetaData::selectRaw('meta_name, COUNT(*) as occurrences')
            ->groupBy('meta_name')
            ->orderByDesc('occurrences')
            ->get()
            ->map(fn($row) => [
                'meta_name'    => $row->meta_name,
                'occurrences'  => $row->occurrences,
                'is_prominent' => $prominent->has($row->meta_name),
                'render_icon'  => (bool) ($settings[$row->meta_name]?->render_icon ?? false),
                'is_relation'  => (bool) ($settings[$row->meta_name]?->is_relation ?? false),
            ])
            ->toArray();
    }

    public function toggleRelation(string $metaName): void
    {
        $setting = MetaSetting::firstOrCreate(
            ['meta_name' => $metaName],
            ['render_icon' => false, 'is_relation' => false]
        );
        $setting->update(['is_relation' => !$setting->is_relation]);
    }

    public function relationMetaNames(): array
    {
        return MetaSetting::where('is_relation', true)->pluck('meta_name')->toArray();
    }

    public function toggleRenderIcon(string $metaName): void
    {
        $setting = MetaSetting::firstOrCreate(
            ['meta_name' => $metaName],
            ['render_icon' => false]
        );
        $setting->update(['render_icon' => !$setting->render_icon]);
    }

    public function iconRenderMetaNames(): array
    {
        return MetaSetting::where('render_icon', true)->pluck('meta_name')->toArray();
    }

    public function allMetaTerms(): array
    {
        return MetaTerm::with('icon')->get()->map(fn($t) => [
            'id'        => $t->id,
            'value'     => $t->value,
            'icon_id'   => $t->icon_id,
            'icon_url'  => $t->icon ? asset('storage/icons/' . $t->icon->filename) : null,
            'icon_name' => $t->icon?->name,
        ])->toArray();
    }

    public function upsertMetaTerm(string $value, int $iconId): void
    {
        MetaTerm::updateOrCreate(
            ['value' => $value],
            ['icon_id' => $iconId]
        );
    }

    public function deleteMetaTerm(int $id): void
    {
        MetaTerm::findOrFail($id)->delete();
    }

    public function metaTermsMap(): array
    {
        return MetaTerm::with('icon')->get()
            ->mapWithKeys(fn($t) => [
                $t->value => asset('storage/icons/' . $t->icon->filename)
            ])->toArray();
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