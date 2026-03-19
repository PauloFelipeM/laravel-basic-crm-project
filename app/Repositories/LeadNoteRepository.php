<?php

namespace App\Repositories;

use App\Models\LeadNote;

class LeadNoteRepository
{
    public function create(array $data): LeadNote
    {
        return LeadNote::create($data);
    }
}
