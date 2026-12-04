<?php

namespace App\Services\Settings;

use App\Models\StoreProfile;

class StoreProfileService
{
    public function settings(): array
    {
        $profile = StoreProfile::current();

        return [
            'name' => $profile?->name ?? '',
            'address' => $profile?->address ?? '',
            'operation_started_at' => $profile?->operation_started_at?->toDateString() ?? '',
            'owner_name' => $profile?->owner_name ?? '',
        ];
    }

    public function update(array $data): StoreProfile
    {
        $profile = StoreProfile::current() ?? new StoreProfile;
        $profile->fill($data)->save();

        return $profile;
    }
}
