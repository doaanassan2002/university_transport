<?php

namespace App\Http\Controllers;

use App\Http\Requests\Stop\StoreStopRequest;
use App\Http\Requests\Stop\UpdateStopRequest;
use App\Http\Resources\StopResource;
use App\Models\Stop;
use App\Services\StopService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SupervisorStopController extends Controller
{
    public function __construct(private readonly StopService $stops)
    {
    }

    // GET /supervisor/stops
    public function index(): AnonymousResourceCollection
    {
        return StopResource::collection($this->stops->all());
    }

    // POST /supervisor/stops
    public function store(StoreStopRequest $request): JsonResponse
    {
        $stop = $this->stops->create($request->validated());

        return (new StopResource($stop))->response()->setStatusCode(201);
    }

    // PUT /supervisor/stops/{stop}
    public function update(UpdateStopRequest $request, Stop $stop): StopResource
    {
        return new StopResource($this->stops->update($stop, $request->validated()));
    }
}