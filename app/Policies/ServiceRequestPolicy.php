<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;

class ServiceRequestPolicy
{
    public function view(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->isAdmin()
            || ($serviceRequest->user_id && (int) $serviceRequest->user_id === (int) $user->id)
            || ($serviceRequest->assigned_technician_id && (int) $serviceRequest->assigned_technician_id === (int) $user->id);
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
