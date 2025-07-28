<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="APIs For Thrift Store",
 *     version="1.0.0"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     in="header",
 *     name="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Helpers\DomainException;
use Illuminate\Http\Response;
/**
*    @OA\Info(
*    title="APIs For Thrift Store",
*    version="1.0.0",
*    ),
*    @OA\SecurityScheme(
*    securityScheme="bearerAuth",
*    in="header",
*    name="bearerAuth",
*    type="http",
*    scheme="bearer",
*    bearerFormat="JWT",
*    ),
*/


/**
 * @OA\Info(
 *     title="APIs For Thrift Store",
 *     version="1.0.0"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     in="header",
 *     name="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Get provider ID if the authenticated user is a provider
     */
    protected function getProviderIdIfApplicable(): ?int
    {
        $user = auth()->user();
        
        if ($user && method_exists($user, 'hasRole') && $user->hasRole('Provider')) {
            return $user->id;
        }
        
        return null;
    }

    /**
     * Authorize access to appointment for providers
     */
    protected function authorizeAppointmentAccess(int $appointmentId, $useCaseAppointment): void
    {
        $user = auth()->user();
        
        if ($user->hasRole('Provider')) {
            $appointment = $useCaseAppointment->getById($appointmentId);
            
            if ($appointment->provider_id !== $user->id) {
                throw new DomainException('Forbidden', Response::HTTP_FORBIDDEN);
            }
        }
    }
}
