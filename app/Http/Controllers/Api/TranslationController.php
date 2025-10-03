<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TranslationController extends Controller
{
    public function __construct(
        protected TranslationRepositoryInterface $repository,
        protected TranslationService $service
    ) {
        //
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 50);

        $filters = $request->only(['key', 'value', 'locale', 'tags']);

        return response()->json($this->repository->search($filters, $perPage));
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'key' => 'required|string',
            'locale_code' => 'required|string|max:5',
            'value' => 'required|string',
            'tags' => 'sometimes|array',
            'tags.*' => 'string',
        ]);

        $translation = $this->service->createTranslation($payload);

        return response()->json($translation, 201);
    }

    public function show(int $id)
    {
        return response()->json($this->repository->find($id));
    }

    public function update(Request $request, int $id)
    {
        $payload = $request->validate([
            'key' => 'sometimes|string',
            'locale_code' => 'sometimes|string|max:5',
            'value' => 'sometimes|string',
            'tags' => 'sometimes|array',
            'tags.*' => 'string',
        ]);

        $translation = $this->service->updateTranslation($id, $payload);

        return response()->json($translation);
    }

    public function destroy(int $id)
    {
        $this->service->deleteTranslation($id);

        return response()->json(['message' => 'Deleted']);
    }

    /**
     * JSON export for frontends: streams results to keep memory low.
     * Returns translations grouped by locale: { "en": {"key1":"val"...}, "fr": {...} }
     */
    public function exportJson(Request $request): StreamedResponse
    {
        $filters = $request->only(['locale']);

        // Use streamed response to keep memory usage low and handle large datasets
        $response = new StreamedResponse(function () use ($filters): void {
            echo '{';

            $firstLocale = true;

            // We'll stream translations grouped by locale code to avoid reading all at once.
            \App\Models\Locale::orderBy('code')->chunk(50, function ($locales) use (&$firstLocale, $filters): void {
                foreach ($locales as $locale) {
                    if ($filters && isset($filters['locale']) && $filters['locale'] !== $locale->code) {
                        continue;
                    }

                    if (! $firstLocale) {
                        echo ',';
                    }

                    echo json_encode($locale->code) . ':';

                    echo '{';

                    $firstKey = true;

                    // Stream translations per locale to reduce memory
                    \App\Models\Translation::where('locale_id', $locale->id)
                        ->orderBy('key')
                        ->chunkById(1000, function ($rows) use (&$firstKey): void {
                            foreach ($rows as $row) {
                                if (! $firstKey) {
                                    echo ',';
                                }

                                // Escape key and value; keep it simple
                                echo json_encode($row->key) . ':' . json_encode($row->value);

                                $firstKey = false;
                            }
                        });

                    echo '}';

                    $firstLocale = false;
                }
            });

            echo '}';
        });

        $response->headers->set('Content-Type', 'application/json');

        return $response;
    }
}
