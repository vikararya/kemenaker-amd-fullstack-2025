<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePetRequest extends FormRequest {
    public function authorize() { return true; }

    public function rules() {
        return [
            'pet_input' => ['required','string','max:255'],
            'owner_id' => ['required','exists:owners,id'],
        ];
    }

    public function messages() {
        return [
            'pet_input.required' => 'Input hewan harus diisi.',
            'owner_id.required' => 'Pilih pemilik hewan.',
            'owner_id.exists' => 'Pemilik tidak valid.',
        ];
    }
}

