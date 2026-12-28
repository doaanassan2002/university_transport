<?php

namespace App\Http\Controllers;

use App\Http\Requests\TripRequest\TripRequestRequest;
use App\Http\Resources\TripRequestResource;
use App\Services\TripRequestService;
use Illuminate\Http\JsonResponse;

class TripRequestController extends Controller
{
    public function __construct(private readonly TripRequestService $tripRequests)
    {
    }

    // [طالب] POST /student/trip-requests  (طلب ذهاب أو تسجيل عودة)
    public function store(TripRequestRequest $request): JsonResponse
    {
        $tripRequest = $this->tripRequests->create($request->user(), $request->validated());

        return (new TripRequestResource($tripRequest))->response()->setStatusCode(201);
    }
}