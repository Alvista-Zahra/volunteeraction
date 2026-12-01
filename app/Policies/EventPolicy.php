<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    // Hanya pembuat event yang boleh mengubah atau menghapusnya
    public function update(User $user, Event $event): bool
    {
        return $event->dibuatOleh($user);
    }

    public function delete(User $user, Event $event): bool
    {
        return $event->dibuatOleh($user);
    }
}
