<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function view(User $user, Quotation $quotation): bool
    {
        return $user->isAdmin() || ($quotation->user_id && (int) $quotation->user_id === (int) $user->id);
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
