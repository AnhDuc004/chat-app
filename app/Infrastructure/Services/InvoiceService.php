<?php

namespace App\Infrastructure\Services;

use App\Application\Services\InvoiceServiceInterface;
use App\Domain\Entities\InvoiceEntity;
use App\Domain\Repositories\InvoiceRepositoryInterface;
use App\Domain\Entities\ProviderInvoiceEntity;
use Barryvdh\DomPDF\Facade\Pdf;
use FontLib\TrueType\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\File;


class InvoiceService implements InvoiceServiceInterface
{
    public function __construct(
        private InvoiceRepositoryInterface $invoiceRepository
    ) {}

    public function getAll(): array
    {
        return $this->invoiceRepository->getAll();
    }

    public function findById(int $id): ?ProviderInvoiceEntity
    {
        return $this->invoiceRepository->findById($id);
    }

    public function create(array $data): InvoiceEntity
    {
        return $this->invoiceRepository->create($data);
    }

    public function updateStatus(int $id, string $status): ProviderInvoiceEntity
    {
        return $this->invoiceRepository->updateStatus($id, $status);
    }

    public function findByIdWithDetails(int $id): ?ProviderInvoiceEntity
    {
        return $this->invoiceRepository->findByIdWithDetails($id);
    }

    public function paginateWithFilter(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->invoiceRepository->paginateWithFilter($filters, $perPage);
    }

    public function exportToPdf(array $filters): string
    {
        $invoices = $this->invoiceRepository->search($filters);

        $pdf = Pdf::loadView('pdf.invoice_list', ['invoices' => $invoices]);

        $filename = 'invoices_' . now()->format('Ymd_His') . '.pdf';
        $directory = storage_path('app/public/pdf');
        $filePath = "{$directory}/{$filename}";

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $pdf->save($filePath);

        return asset("storage/pdf/{$filename}");
    }
}
