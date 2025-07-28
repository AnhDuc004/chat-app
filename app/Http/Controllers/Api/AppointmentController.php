<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Appointment\UseCaseAppointment;
use App\Application\UseCases\Appointment\RefundAppointmentUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\CancelAppointmentRequest;
use App\Http\Requests\RebookAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Http\Resources\AppointmentWithPaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AppointmentController extends \App\Http\Controllers\Controller
{
    const ADMIN_APPOINTMENT_FILTERS = ['search', 'status', 'payment_status', 'date_from', 'date_to', 'sort_by', 'sort_order'];
    const PROVIDER_APPOINTMENT_FILTERS = ['search', 'status', 'payment_status', 'date_from', 'date_to', 'sort_by', 'sort_order'];
    const DEFAULT_PER_PAGE = 15;
    const DEFAULT_PROVIDER_PER_PAGE = 10;

    public function __construct(
        private UseCaseAppointment $useCaseAppointment
    ) {}

    public function index()
    {
        try {
            $providerId = $this->getProviderIdIfApplicable();
            $appointments = $this->useCaseAppointment->getAll($providerId);

            return ApiResponse::success(AppointmentResource::collection($appointments));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function providerIndex(Request $request)
    {
        $filters = $request->only(self::PROVIDER_APPOINTMENT_FILTERS);
        $perPage = $request->input('per_page', self::DEFAULT_PROVIDER_PER_PAGE);
        try {
            $providerId = $this->getProviderIdIfApplicable();
            $result = $this->useCaseAppointment->getAllForProvider($providerId, $filters, $perPage);
            return ApiResponse::successWithPagination(
                AppointmentResource::collection($result['data']),
                $result['pagination']
            );
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getServiceForBooking(int $serviceId)
    {
        try {

            $data = $this->useCaseAppointment->getServiceForBooking($serviceId);

            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function storeWithPayment(StoreAppointmentRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->useCaseAppointment->createWithPayment($data);
            return ApiResponse::success($result, Response::HTTP_CREATED);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function show($id)
    {
        try {
            $appointment = $this->useCaseAppointment->getById($id);
            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function update(UpdateAppointmentRequest $request, $id)
    {
        try {
            $this->authorizeAppointmentAccess($id, $this->useCaseAppointment);

            $appointment = $this->useCaseAppointment->update($id, $request->validated());
            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function destroy($id)
    {
        try {
            $this->authorizeAppointmentAccess($id, $this->useCaseAppointment);

            $this->useCaseAppointment->delete($id);
            return ApiResponse::success(null, Response::HTTP_NO_CONTENT);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function search(Request $request)
    {
        try {
            $email = $request->input('email');
            $providerId = $this->getProviderIdIfApplicable();

            $appointments = $this->useCaseAppointment->searchByEmail($email, $providerId);
            return ApiResponse::success(AppointmentResource::collection($appointments));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function storeWithoutPayment(StoreAppointmentRequest $request)
    {
        try {
            $appointment = $this->useCaseAppointment->create($request->validated());
            return ApiResponse::success(new AppointmentResource($appointment), Response::HTTP_CREATED);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function cancel(CancelAppointmentRequest $request, $id)
    {
        try {
            $appointment = $this->useCaseAppointment->cancel($id, $request->validated());
            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function refund(int $id, RefundAppointmentUseCase $useCase)
    {
        try {
            $useCase->execute($id);
            return ApiResponse::success(['message' => 'Refund successful']);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function showAppointmentForUser(int $id)
    {
        try {
            $appointment = $this->useCaseAppointment->findByIdAndUser($id);
            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function rebook(int $id, RebookAppointmentRequest $request)
    {
        try {
            $appointment = $this->useCaseAppointment->rebook($id, $request->validated());

            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), 500);
        }
    }

    public function getClientUseService()
    {
        try {
            $providerId = auth()->id();

            $appointment = $this->useCaseAppointment->getClientsOfProvider($providerId);
            return ApiResponse::success(new AppointmentResource($appointment));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getUserAppointments()
    {
        try {
            $appointments = $this->useCaseAppointment->getUserAppointments();
            return ApiResponse::success($appointments);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    // Admin method
    public function adminIndex(Request $request)
    {
        $filters = $request->only(self::ADMIN_APPOINTMENT_FILTERS);
        $perPage = $request->input('per_page', self::DEFAULT_PER_PAGE);
        try {
            $result = $this->useCaseAppointment->getAllForAdmin($filters, $perPage);
            return ApiResponse::successWithPagination(
                AppointmentResource::collection($result['data']),
                $result['pagination']
            );
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}
