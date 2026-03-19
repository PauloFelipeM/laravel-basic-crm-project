<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\User;
use App\Repositories\LeadNoteRepository;

class LeadNoteService
{
    public function __construct(private LeadNoteRepository $leadNoteRepository) {}

    public function createNote(Lead $lead, User $user, string $note): LeadNote
    {
        return $this->leadNoteRepository->create([
            'lead_id' => $lead->id,
            'user_id' => $user->id,
            'note' => $note,
        ]);
    }
}
