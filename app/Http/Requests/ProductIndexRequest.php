<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public const SORT_PRICE_ASC = 'price_asc';
    public const SORT_PRICE_DESC = 'price_desc';
    public const SORT_RATING_DESC = 'rating_desc';
    public const SORT_NEWEST = 'newest';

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
            'q' => ['nullable', 'string', 'max:255'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0', 'gte:price_from'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'in_stock' => ['nullable', 'boolean'],
            'rating_from' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'sort' => [
                'nullable',
                'string',
                Rule::in([
                    self::SORT_PRICE_ASC,
                    self::SORT_PRICE_DESC,
                    self::SORT_RATING_DESC,
                    self::SORT_NEWEST,
                ]),
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . config('products.pagination.max_per_page')],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('q')) {
            $this->merge([
                'q' => trim((string) $this->query('q')),
            ]);
        }

        if ($this->has('in_stock') && is_string($this->in_stock)) {
            $value = strtolower(trim($this->in_stock));

            if ($value === 'true') {
                $this->merge(['in_stock' => true]);
            } elseif ($value === 'false') {
                $this->merge(['in_stock' => false]);
            }
        }
    }

    public function filters(): array
    {
        return $this->validated();
    }

    public function perPage(): int
    {
        return (int) ($this->validated()['per_page'] ?? config('products.pagination.default_per_page'));
    }

    public function sort(): string
    {
        return $this->validated()['sort'] ?? self::SORT_NEWEST;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Переданы некорректные параметры запроса',
            'errors' => $validator->errors(),
        ], 422));
    }
}
