<?php

declare(strict_types=1);

namespace Infrastructure\Repositories;

use Domain\Interfaces\ContentRepositoryInterface;
use Domain\Content as DomainContent;
use App\Models\Content;
use Domain\MetaData;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ContentRepository implements ContentRepositoryInterface
{
    private ?int $createdId;
    private bool $rememberIds = false;

    public function all(): array
    {
        return Content::all()->map(function ($item) {
            if ($this->rememberIds) {
                return $item->toDomainWithIds();
            }
            return $item->toDomain();
        })->toArray();
    }

    public function paginate(int $page, int $perPage): array
    {
        $paginatedItems = Content::with('metadata.valueable')
            ->paginate($perPage, ['*'], 'page', $page)
            ->items();

        return array_map(function ($item) {
            if ($this->rememberIds) {
                return $item->toDomainWithIds();
            }
            return $item->toDomain();
        }, $paginatedItems);
    }

    public function paginateWithLengthAware(int $page, int $perPage): LengthAwarePaginator
    {
        return Content::with('metadata.valueable')
            ->paginate($perPage, ['*'], 'page', $page)
            ->through(fn(Content $content) => $content->toDomainWithIds());
    }

    public function searchPaginate(string $term, int $page, int $perPage): LengthAwarePaginator
    {
        $allTables = array_map(
            fn($t) => array_values((array) $t)[0],
            DB::select("SHOW TABLES LIKE '%\_metadata'")
        );

        $metadataTables = array_filter($allTables, fn($t) => $t !== 'metadata_metadata');

        $contentIds = collect();
        foreach ($metadataTables as $table) {
            $ids = DB::table($table)
                ->join('metadata', function ($join) use ($table) {
                    $join->on("{$table}.id", '=', 'metadata.valueable_id')
                         ->where('metadata.valueable_type', '=', $this->tableToModelClass($table));
                })
                ->where("{$table}.value", 'LIKE', "%{$term}%")
                ->pluck('metadata.content_id');
            $contentIds = $contentIds->merge($ids);
        }

        return Content::with('metadata.valueable')
            ->whereIn('id', $contentIds->unique()->values())
            ->paginate($perPage, ['*'], 'page', $page)
            ->through(fn(Content $content) => $content->toDomainWithIds());
    }

    private function tableToModelClass(string $table): string
    {
        $map = [
            'string_metadata'    => \App\Models\StringMetaData::class,
            'int_metadata'       => \App\Models\IntegerMetaData::class,
            'float_metadata'     => \App\Models\FloatMetaData::class,
            'boolean_metadata'   => \App\Models\BooleanMetaData::class,
            'datetime_metadata'  => \App\Models\DatetimeMetaData::class,
            'long_text_metadata' => \App\Models\LongTextMetaData::class,
        ];
        return $map[$table] ?? $table;
    }

    public function find(int $id): ?DomainContent
    {
        return Content::find($id)->toDomain();
    }

    public function create(): DomainContent
    {
        $createdModel = Content::create([]);
        $this->createdId = $createdModel->id;
        return $createdModel->toDomain();
    }

    public function delete(int $id): bool
    {
        $content = Content::find($id);

        if ($content) {
            $metadatas = $content->metadata;
            foreach ($metadatas as $metadata) {
                $metadata->valueable()->delete();
                $metadata->delete();
            }
            return $content->delete();
        }
        return false;
    }

    public function getCreatedId(): int
    {
        return $this->createdId;
    }

    public function add(DomainContent $content): void
    {
        $persistingModel = Content::create();

        $contentMetaDatas = $content->metaDatas;
        array_walk($contentMetaDatas, function (MetaData $metaData) use ($persistingModel) {
            $metaData->setContentId($persistingModel->id);
            $metaDataModel = $metaData->toModel();

            /** @var \App\Models\StringMetaData|\App\Models\IntegerMetaData */
            $metaDataValueModel = $metaDataModel->valueable;
            $metaDataValueModel->save();
            $metaDataValueModel->metadata()->save($metaDataModel);
        });
    }

    public function rememberIds(): self
    {
        $this->rememberIds = true;
        return $this;
    }

    public function update(DomainContent $domainContent): void
    {
        $contentId = $domainContent->id;
        $dbContent = Content::find($contentId);

        foreach ($dbContent->metadata as $metadata) {
            $metadata->valueable()->delete();
            $metadata->delete();
        }

        foreach ($domainContent->metaDatas as $metaData) {
            $metaData->setContentId($dbContent->id);
            $metaDataModel = $metaData->toModel();
            $metaDataValueModel = $metaDataModel->valueable;
            $metaDataValueModel->save();
            $metaDataValueModel->metadata()->save($metaDataModel);
        }
    }
}
