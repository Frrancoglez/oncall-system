<?php

namespace App\Http\Requests\Oncall;

use App\Models\Oncall;
use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class UpdateOncallRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date'        => 'sometimes|date',
            'id_type'     => 'sometimes|integer|exists:oncall_types,id',
            'id_engineer' => 'sometimes|integer|exists:engineers,id',
        ];
    }

    public function messages()
    {
        return [
            'date.date'            => 'The date must be a valid date.',

            'id_type.integer'      => 'The oncall type must be a valid ID.',
            'id_type.exists'       => 'The selected oncall type does not exist.',

            'id_engineer.integer'  => 'The engineer must be a valid ID.',
            'id_engineer.exists'   => 'The selected engineer does not exist.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('date')) {
                $inputDate = Carbon::parse($this->input('date'))->startOfDay();
                $nowDate = Carbon::now()->startOfDay();

                if ($inputDate->lt($nowDate)) {
                    $validator->errors()->add('date', 'The date cannot be earlier than the current one.');
                }

                $engineerExists = Oncall::where('date', $this->input('date'))
                    ->where('id_engineer', $this->input('id_engineer'))
                    ->exists();
                if ($engineerExists) {
                    $validator->errors()->add('id_engineer', 'This engineer is already assigned to an oncall for this date.');
                }
            }
        });
    }
}
