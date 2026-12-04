<?php

namespace App\Services\MasterFile;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MasterFileService
{
    public function listing(User $user, mixed $requestedType, array $query): array
    {
        $definitions = collect(config('masterfile.types'))
            ->filter(fn (array $definition): bool => $user->can('masterfile.view') || $user->can($definition['permission']));
        $selectedType = is_string($requestedType) && $definitions->has($requestedType)
            ? $requestedType
            : $definitions->keys()->first();

        $types = $definitions->map(function (array $definition, string $type) use ($user, $selectedType, $query): array {
            $model = $definition['model'];

            return [
                'key' => $type,
                'label' => $definition['label'],
                'permission' => $definition['permission'],
                'canManage' => $user->can($definition['permission']),
                'fields' => $definition['fields'],
                'records' => $type === $selectedType
                    ? $model::query()->forMasterFile()->paginate(20)->appends($query)
                    : null,
            ];
        })->values();

        return ['types' => $types, 'selectedType' => $selectedType];
    }

    public function create(User $user, string $type, array $data): void
    {
        [, $model] = $this->resolveType($user, $type);

        DB::transaction(function () use ($type, $model, $data): void {
            if ($type === 'taxes' && ($data['is_default'] ?? false)) {
                $model::query()->update(['is_default' => false]);
            }

            $model::create($data);
        });
    }

    public function update(User $user, string $type, int $id, array $data): void
    {
        [, $model] = $this->resolveType($user, $type);
        $record = $model::query()->findOrFail($id);

        DB::transaction(function () use ($type, $model, $record, $data): void {
            if ($type === 'taxes' && ($data['is_default'] ?? false)) {
                $model::query()->where('id', '!=', $record->getKey())->update(['is_default' => false]);
            }

            $record->update($data);
        });
    }

    public function deactivate(User $user, string $type, int $id): void
    {
        [, $model] = $this->resolveType($user, $type);
        $record = $model::query()->findOrFail($id);

        if (method_exists($record, 'deactivate')) {
            $record->deactivate();
        } else {
            $record->update(['is_active' => false]);
        }
    }

    /** @return array{array<string, mixed>, class-string<Model>} */
    private function resolveType(User $user, string $type): array
    {
        $definition = config("masterfile.types.{$type}");
        abort_unless($definition, 404);
        abort_unless($user->can($definition['permission']), 403);

        return [$definition, $definition['model']];
    }
}
