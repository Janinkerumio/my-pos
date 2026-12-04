<?php

namespace App\Http\Requests;

use App\Models\Reason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MasterFileDataRequest extends FormRequest
{
    private ?array $definition = null;

    public function authorize(): bool
    {
        $definition = $this->definition();
        abort_unless($definition, 404);

        return $this->user()?->can($definition['permission']) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $definition = $this->definition();
        abort_unless($definition, 404);
        $checkboxes = [];

        foreach ($definition['fields'] as $name => $field) {
            if (($field['type'] ?? null) === 'checkbox') {
                $checkboxes[$name] = (bool) $this->input($name, false);
            }
        }

        $this->merge($checkboxes);
    }

    public function rules(): array
    {
        $definition = $this->definition();
        abort_unless($definition, 404);
        $model = $definition['model'];
        $id = $this->route('id');
        /** @var Model $record */
        $record = $id ? $model::query()->findOrFail($id) : new $model;
        $rules = [];

        foreach ($definition['fields'] as $name => $field) {
            $rules[$name] = $field['rules'] ?? [];
            if ($field['unique'] ?? false) {
                $unique = Rule::unique($record->getTable(), $name);
                $rules[$name][] = $record->exists ? $unique->ignore($record->getKey()) : $unique;
            }
        }

        if ($record instanceof Reason) {
            $uniqueReason = Rule::unique('reasons', 'name')->where(fn ($query) => $query->where('type', $this->input('type')));
            $rules['name'][] = $record->exists ? $uniqueReason->ignore($record->getKey()) : $uniqueReason;
        }

        return $rules;
    }

    private function definition(): ?array
    {
        if ($this->definition !== null) {
            return $this->definition;
        }

        $type = $this->route('type');

        return $this->definition = is_string($type) ? config("masterfile.types.{$type}") : null;
    }
}
