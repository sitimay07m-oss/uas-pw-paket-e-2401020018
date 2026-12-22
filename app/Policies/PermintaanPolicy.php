<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    /** Admin boleh melihat semua; pemohon hanya miliknya sendiri. */
    public function view(User $user, Permintaan $permintaan): bool
    {
        return $user->isAdmin() || $permintaan->user_id === $user->id;
    }

    /** Hanya pemilik yang boleh membatalkan (syarat status dicek di controller). */
    public function batal(User $user, Permintaan $permintaan): bool
    {
        return $permintaan->user_id === $user->id;
    }
}
