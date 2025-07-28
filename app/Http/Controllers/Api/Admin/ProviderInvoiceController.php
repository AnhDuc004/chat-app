<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Helpers\DomainException;
use App\Http\Controllers\Controller;
use App\Application\UseCases\Admin\ProviderInvoice\GetAllProviderInvoicesUseCase;



class ProviderInvoiceController extends Controller
{
    public function __construct(
        private GetAllProviderInvoicesUseCase $getAllUseCase,
    ) {}

    public function index(Request $request)
    {
        try {
            $filters = [
                'provider_id' => $request->input('provider_id'),
                'status' => $request->input('status'),
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to'),
            ];

            $data = $this->getAllUseCase->execute($filters);

            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return ApiResponse::fail($e->getMessage(), 500);
        }
    }
}
