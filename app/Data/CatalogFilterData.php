<?php

namespace App\Data;

class CatalogFilterData {
    public function __construct(
        public readonly ?string $q = null,
        public readonly ?string $category = null,
        public readonly ?string $operation = null,
        public readonly string $sort = 'newest',
        public readonly int $page = 1,
        public readonly int $perPage = 9,
        public readonly ?float $maxPrice = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            q: $data['q'] ?? null,
            category: $data['category'] ?? null,
            operation: $data['operation'] ?? null,
            sort: $data['sort'] ?? 'newest',
            page: (int) ($data['page'] ?? 1),
            perPage: (int) ($data['per_page'] ?? 9),
        );
    }
}