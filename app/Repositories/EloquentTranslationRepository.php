<?php

namespace App\Repositories;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class EloquentTranslationRepository implements TranslationRepositoryInterface
{
    public function find(int $id)
    {
        return Translation::with('locale', 'tags')->findOrFail($id);
    }

    public function findByKeyAndLocale(string $key, string $localeCode)
    {
        return Translation::where('key', $key)
            ->whereHas('locale', fn(Builder $q) => $q->where('code', $localeCode))
            ->with('tags')
            ->first();
    }

    public function create(array $data)
    {
        // Expect 'tags' => ['web','mobile'] optional, and 'locale_code'
        return DB::transaction(function () use ($data) {
            $locale = Locale::firstOrCreate(['code' => $data['locale_code']]);

            $translation = Translation::create([
                'key' => $data['key'],
                'locale_id' => $locale->id,
                'value' => $data['value'],
            ]);

            if (! empty($data['tags']) && is_array($data['tags'])) {
                $tagIds = [];
                foreach ($data['tags'] as $tagName) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }

                $translation->tags()->sync($tagIds);
            }

            return $translation->load('tags', 'locale');
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $translation = Translation::findOrFail($id);

            if (isset($data['locale_code'])) {
                $locale = Locale::firstOrCreate(['code' => $data['locale_code']]);
                $data['locale_id'] = $locale->id;
                unset($data['locale_code']);
            }

            $translation->update($data);

            if (array_key_exists('tags', $data)) {
                $tagIds = [];
                foreach ($data['tags'] as $tagName) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }

                $translation->tags()->sync($tagIds);
            }

            return $translation->load('tags', 'locale');
        });
    }

    public function delete(int $id): bool
    {
        return Translation::findOrFail($id)->delete();
    }

    public function search(array $filters, int $perPage = 50): LengthAwarePaginator
    {
        $query = Translation::query()->with('locale', 'tags');

        if (! empty($filters['key'])) {
            $query->where('key', 'like', '%' . $filters['key'] . '%');
        }

        if (! empty($filters['value'])) {
            $query->where('value', 'like', '%' . $filters['value'] . '%');
        }

        if (! empty($filters['locale'])) {
            $query->whereHas('locale', fn(Builder $q) => $q->where('code', $filters['locale']));
        }

        if (! empty($filters['tags']) && is_array($filters['tags'])) {
            $query->whereHas('tags', fn(Builder $q) => $q->whereIn('name', $filters['tags']));
        }

        return $query->paginate($perPage);
    }

    public function streamForExport(callable $callback, ?array $filters = null): void
    {
        $query = Translation::query()->with('locale');

        if (! empty($filters['locale'])) {
            $query->whereHas('locale', fn(Builder $q) => $q->where('code', $filters['locale']));
        }

        // chunkById is efficient for large tables
        $query->orderBy('id')->chunkById(1000, function ($rows) use ($callback): void {
            foreach ($rows as $row) {
                $callback($row);
            }
        });
    }
}
