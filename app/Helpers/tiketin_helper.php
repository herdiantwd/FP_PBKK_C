<?php

function rupiah(int|string|null $value): string
{
    if ((int) $value === 0) {
        return 'Gratis';
    }

    return 'Rp' . number_format((int) $value, 0, ',', '.');
}

function current_user(): ?array
{
    $id = session()->get('user_id');
    if (!$id) {
        return null;
    }

    return (new \App\Models\UserModel())->withRole((int) $id);
}

function badge_class(string $status): string
{
    return match ($status) {
        'Paid', 'Valid', 'active', 'published' => 'success',
        'Pending', 'draft' => 'warning',
        'Used' => 'primary',
        default => 'secondary',
    };
}
