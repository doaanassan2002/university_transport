<?php

namespace App\Http\Controllers;

use App\Http\Resources\StopOptionResource;
use App\Services\StopService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


use Illuminate\Http\Request;

class StopController extends Controller
{
      public function __construct(private readonly StopService $stops)
    {
    }

    // GET /student/stops  (قائمة موقع الصعود/النزول)
    public function index(): AnonymousResourceCollection
    {
        return StopOptionResource::collection($this->stops->active());
    }
}
