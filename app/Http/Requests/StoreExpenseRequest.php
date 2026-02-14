<?php
namespace App\Http\Requests;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01|max:9999999999.99',
            'wallet_id' => [
                'required',
                Rule::exists('wallets', 'id')->where('user_id', $this->user()->id),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                     $query->whereNull('user_id')->orWhere('user_id', $this->user()->id);
                }),
            ],
            'note' => 'nullable|string|max:500',
            'spent_at' => 'required|date|before_or_equal:today',
        ];
    }
}