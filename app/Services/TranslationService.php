<?php

namespace App\Services;

use App\Repositories\Contracts\TranslationRepositoryInterface;

class TranslationService
{
    public function __construct(
        protected TranslationRepositoryInterface $repository
    ) {}

    public function createTranslation(array $data)
    {
        // business rules/validation can go here (or in FormRequest)
        return $this->repository->create($data);
    }

    public function updateTranslation(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteTranslation(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
