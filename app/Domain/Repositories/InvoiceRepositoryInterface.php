<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\ProviderInvoiceEntity;
use App\Domain\Entities\InvoiceEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;



interface InvoiceRepositoryInterface
{

    public function getAll(): array;

    public function findById(int $id): ?ProviderInvoiceEntity;

    public function create(array $data): InvoiceEntity;

    public function findByIdWithDetails(int $id): ?ProviderInvoiceEntity;

    public function paginateWithFilter(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function search(array $filters = []);
}
