<?php

namespace App\Repositories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class LeadRepository
{
    public function getAllWithAssignedUser(): Collection
    {
        return Lead::with('assignedUser')->get();
    }

    public function findOrFail(int $id): Lead
    {
        return Lead::findOrFail($id);
    }
}
