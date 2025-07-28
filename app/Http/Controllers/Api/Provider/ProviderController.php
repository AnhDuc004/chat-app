<?php

namespace App\Http\Controllers\Api\Provider;

use App\Application\UseCases\Provider\GetInvoicesByProviderUseCase;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\ProviderInvoice;

class ProviderController
{
    public function __construct(
        private GetInvoicesByProviderUseCase $getInvoicesByProviderUseCase
    ) {}

    public function getAllInvoices(Request $request)
    {
        $providerId = auth()->id();
        $perPage = $request->input('per_page', 15);


        $paginator = $this->getInvoicesByProviderUseCase->execute($providerId, $perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn($invoice) => $invoice->toArray())->all(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        ]);
    }

    public function getInvoicesByProviderInvoice(Request $request, $providerInvoiceId)
    {
        $query = Invoice::with('invoice')
            ->where('invoice_id', $providerInvoiceId);

        if ($request->has('service_name')) {
            $query->where('service_name', 'like', '%' . $request->input('service_name') . '%');
        }

        $perPage = $request->input('per_page', 15);
        $paginator = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(function ($invoice) {
                return [
                    ...$invoice->toArray(),
                    'provider_invoice' => $invoice->providerInvoice ? $invoice->providerInvoice->toArray() : null,
                ];
            }),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        ]);
    }
}
