<?php

namespace App\Http\Requests\Pengawas;

use Illuminate\Foundation\Http\FormRequest;

class TolakPemusnahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengawas() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan_pengawas' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
