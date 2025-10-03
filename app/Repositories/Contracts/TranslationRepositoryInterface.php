<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TranslationRepositoryInterface
{
    public function find(int $id);

    public function findByKeyAndLocale(string $key, string $localeCode);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): bool;

    /**
     * Search translations by key, value, tags, or locale, with pagination.
     */
    public function search(array $filters, int $perPage = 50): LengthAwarePaginator;

    /**
     * Stream translations in chunks for export.
     */
    public function streamForExport(callable $callback, ?array $filters = null): void;
}
