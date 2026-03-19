<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadNoteRequest;
use App\Http\Resources\LeadNoteResource;
use App\Models\Lead;
use App\Services\LeadNoteService;
use Illuminate\Support\Facades\Auth;

class LeadNoteController extends Controller
{
    public function __construct(private LeadNoteService $leadNoteService) {}

    public function store(StoreLeadNoteRequest $request, Lead $lead): LeadNoteResource
    {
        $note = $this->leadNoteService->createNote(
            lead: $lead,
            user: Auth::user(),
            note: $request->validated('note'),
        );

        return new LeadNoteResource($note);
    }
}
