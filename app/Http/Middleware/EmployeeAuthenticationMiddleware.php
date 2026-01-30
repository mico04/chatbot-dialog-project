<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\EmployeeUserService;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\Cache;

class EmployeeAuthenticationMiddleware
{
    use ResponseTrait;
    protected $employee_user_service;

    public function __construct(EmployeeUserService $employee_user_service){
        $this->employee_user_service = $employee_user_service;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $employee_id = $request->employee_id;
        $token = $request->bearerToken();

        if (!$employee_id || !$token) {
            return response()->json($this->errorResponseAuthentication(['error' => 'Token and Employee ID are required']),401);
        }

        // Attempt to authenticate the user using the HRMS session token
        try {
            $user = $this->employee_user_service->showEmployeeUserAuthentication($employee_id, $token);
            if (count($user) === 0) {
                return response()->json($this->errorResponseAuthentication(['error' => "User not found or token is invalid"]), 401);
            }
            Cache::put("{$request->ip()}_{$token}", $employee_id);

        } catch (\Exception $e) {
            return response()->json($this->errorResponseAuthentication(['error' => $e]), 401);
        }

        return $next($request);
    }
}
