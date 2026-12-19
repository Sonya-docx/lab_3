<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CatalogFilterRequest extends FormRequest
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
            'q' => ['nullable', 'string', 'max:100'],

            'category' => [
                'nullable',
                'string',
                'exists:categories,name',
            ],

            'operation' => [
                'nullable',
                'string',
                Rule::in(Product::OPERATIONS),
            ],

            'sort' => [
                'sometimes',
                'string',
                Rule::in([
                    'newest',
                    'price_asc',
                    'price_desc',
                ]),
            ],

            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'sometimes',
                'integer',
                Rule::in([9, 12, 24]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'q.string' => 'Пошуковий запит має бути текстом.',
            'q.max' => 'Пошуковий запит не може перевищувати 100 символів.',

            'category.string' => 'Назва категорії має бути текстом.',
            'category.exists' => 'Обраної категорії не існує.',

            'operation.string' => 'Операція має бути текстом.',
            'operation.in' => 'Обрана операція недоступна.',

            'sort.string' => 'Параметр сортування має бути текстом.',
            'sort.in' => 'Обраний спосіб сортування недоступний.',

            'page.integer' => 'Номер сторінки має бути цілим числом.',
            'page.min' => 'Номер сторінки повинен бути не меншим за 1.',

            'per_page.integer' => 'Кількість записів має бути цілим числом.',
            'per_page.in' => 'Дозволено показувати 9, 12 або 24 записи.',
        ];
    }


    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'debug' => 'Викликано failedValidation',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
