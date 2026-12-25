<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    /** Admin boleh melihat semua; Customer hanya pesanan miliknya. */
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin() || $pesanan->user_id === $user->id;
    }

    /** Aksi yang hanya boleh dilakukan pemilik pesanan (Customer). */
    public function kelola(User $user, Pesanan $pesanan): bool
    {
        return $user->isCustomer() && $pesanan->user_id === $user->id;
    }
}
