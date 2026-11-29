<?php

namespace App\Http\Requests\Pengawas;

use Illuminate\Foundation\Http\FormRequest;

class SetujuiPemusnahanRequest extends FormRequest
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
        return [];
    }
}
