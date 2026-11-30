<?php

namespace App\Http\Requests;

class UpdateProductRequest extends StoreProductRequest
{
    /**
     * Checked here rather than in the controller so a non-owner gets a 403
     * before validation runs, instead of a validation redirect.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('product'));
    }
}
