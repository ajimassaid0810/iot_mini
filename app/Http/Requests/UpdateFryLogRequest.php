<?php

namespace App\Http\Requests;

use App\Models\FryLog;
use App\Models\Preset;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFryLogRequest extends FormRequest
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
            'preset_id' => ['required', 'integer', Rule::exists('presets', 'id')],
            'fry_date' => ['required', 'date'],
            'qty' => ['required', 'integer', 'min:1'],
            'temperature' => ['required', 'numeric', 'min:0'],
            'fry_time' => ['required', 'integer', 'min:1'],
            'result' => ['required', 'string', Rule::in(FryLog::RESULTS)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $preset = Preset::query()->find($this->integer('preset_id'));

                if (! $preset) {
                    return;
                }

                if ($preset->product_id !== $this->integer('product_id')) {
                    $validator->errors()->add('preset_id', 'Preset yang dipilih tidak sesuai dengan produk.');
                }
            },
        ];
    }
}
