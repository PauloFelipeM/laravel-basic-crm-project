<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeadResource;
use App\Repositories\LeadRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeadController extends Controller
{
    public function __construct(private LeadRepository $leadRepository) {}

    public function index(): AnonymousResourceCollection
    {
        return LeadResource::collection($this->leadRepository->getAllWithAssignedUser());
    }
}
