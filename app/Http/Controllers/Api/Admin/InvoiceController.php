<?php

namespace App\Http\Controllers\Api\Admin;

use App\Application\UseCases\Admin\Invoice\ExportInvoicePdfUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Invoice\UpdateInvoiceStatusRequest;
use App\Application\UseCases\Admin\Invoice\ListInvoicesUseCase;
use App\Application\UseCases\Admin\Invoice\GetInvoiceDetailUseCase;
use App\Application\UseCases\Admin\Invoice\UpdateInvoiceUseCase;
use App\Application\UseCases\Admin\Invoice\ListInvoicesWithFilterUseCase;
use App\Http\Requests\Admin\Invoice\ExportInvoiceRequest;
use App\Infrastructure\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(
        private ListInvoicesUseCase  $listInvoicesUseCase,
        private GetInvoiceDetailUseCase $getInvoiceDetailUseCase,
        private ListInvoicesWithFilterUseCase $listInvoicesWithFilterUseCase,
        private InvoiceService $invoiceService,
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $perPage = $request->input('per_page', 15);
        $businessName = $request->input('business_name');

        $paginator = $this->listInvoicesWithFilterUseCase->execute($filters, $perPage, $businessName);


        $data = $paginator->getCollection()->map(fn($invoice) => $invoice->toArray())->all();

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        ]);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['search', 'status']);

        $url = $this->invoiceService->exportToPdf($filters);

        return response()->json([
            'success' => true,
            'message' => 'Xuất PDF thành công',
            'url' => $url
        ]);
    }
}
