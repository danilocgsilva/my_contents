<?php

declare(strict_types=1);

namespace Domain\Interfaces;

use Domain\Interfaces\PaginatableInterface;
use Domain\Content;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContentRepositoryInterface extends PaginatableInterface
{
    public function all(): array;
    public function find(int $id): ?Content;
    public function create(): Content;
    public function delete(int $id): bool;
    public function getCreatedId(): int;
    public function add(Content $content): void;
    public function rememberIds(): self;
    public function update(Content $content): void;
    public function searchPaginate(string $term, int $page, int $perPage): LengthAwarePaginator;
}
