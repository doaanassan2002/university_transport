<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\TripDirection;
use App\Http\Requests\TimeSlot\TimeSlotRequest;
use App\Http\Resources\TimeSlotResource;
use App\Models\TimeSlot;
use App\Services\TimeSlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class TimeSlotController extends Controller
{
    public function __construct(private readonly TimeSlotService $slots)
    {
    }

    // [مشرف] GET /supervisor/time-slots?direction=outbound  (كل الأوقات بما فيها المعطّلة)
    public function index(TimeSlotRequest $request): AnonymousResourceCollection
    {
        return TimeSlotResource::collection(
            $this->slots->all($request->enum('direction', TripDirection::class))
        );
    }

    // [طالب] GET /student/time-slots?direction=outbound  (الفعّالة فقط)
    public function active(TimeSlotRequest $request): AnonymousResourceCollection
    {
        return TimeSlotResource::collection(
            $this->slots->active($request->enum('direction', TripDirection::class))
        );
    }

    // [مشرف] POST /supervisor/time-slots
    public function store(TimeSlotRequest $request): JsonResponse
    {
        $slot = $this->slots->create($request->validated());

        return (new TimeSlotResource($slot))->response()->setStatusCode(201);
    }

    // [مشرف] PATCH /supervisor/time-slots/{time_slot}
    public function update(TimeSlotRequest $request, TimeSlot $timeSlot): TimeSlotResource
    {
        return new TimeSlotResource(
            $this->slots->setActive($timeSlot, $request->boolean('is_active'))
        );
    }
}
