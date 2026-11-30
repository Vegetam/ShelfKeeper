<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /**
     * Creating is open to any user; renaming requires owning the category
     * (checked before validation so non-owners get a 403).
     */
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category === null || $this->user()->can('update', $category);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')
                    ->where('user_id', $this->user()->id)
                    ->ignore($this->route('category')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'You already have a category with this name.',
        ];
    }
}
