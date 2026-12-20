<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Property;
use App\Models\SiteNotification;
use App\Models\User;

/** الطلب الجديد يخطر مالك الشقة، ولو مش مربوط بحساب يخطر الإدارة */
trait NotifiesPropertySide
{
    protected function notifyPropertySide(Property $property, string $type, string $title): void
    {
        $ownerUser = $property->owner?->user;
        if ($ownerUser) {
            SiteNotification::send($ownerUser, $type, $title, $property->title, route('manage.extra.index'));

            return;
        }
        foreach (User::where('role', 'admin')->get() as $admin) {
            SiteNotification::send($admin, $type, $title, $property->title, route('manage.extra.index'));
        }
    }

    protected function canManageProperty($user, Property $property): bool
    {
        return $user->role === 'admin'
            || ($user->owner && $property->owner_id === $user->owner->id);
    }
}
