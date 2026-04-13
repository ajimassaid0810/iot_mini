<?php

namespace App\Http\Requests;

use App\Models\Preset;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePresetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'min_temp' => ['required', 'numeric', 'min:0'],
            'max_temp' => ['required', 'numeric', 'min:0'],
            'target_temp' => ['required', 'numeric', 'min:0'],
            'flame_level' => ['required', 'string', Rule::in(Preset::FLAME_LEVELS)],
            'fry_time' => ['required', 'integer', 'min:1'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $minTemp = (float) $this->input('min_temp', 0);
                $maxTemp = (float) $this->input('max_temp', 0);
                $targetTemp = (float) $this->input('target_temp', 0);

                if ($maxTemp < $minTemp) {
                    $validator->errors()->add('max_temp', 'Suhu maksimum harus lebih besar atau sama dengan suhu minimum.');
                }

                if ($targetTemp < $minTemp || $targetTemp > $maxTemp) {
                    $validator->errors()->add('target_temp', 'Suhu target harus berada di antara suhu minimum dan maksimum.');
                }
            },
        ];
    }
}
