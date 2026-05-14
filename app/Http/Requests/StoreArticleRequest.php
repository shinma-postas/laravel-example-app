<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreArticleRequest extends FormRequest
{
    // /**
    //  * Determine if the user is authorized to make this request.
    //  */
    // public function authorize(): bool
    // {
    //     return true;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'author' => ['required', 'string', 'max:25'],
            'content' => ['required', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'title.required' => ':attributeは必須です。',
            'title.string' => ':attributeは文字列でなければなりません。',
            'title.min' => ':attributeは最低:min文字必要です。',
            'title.max' => ':attributeは最大:max文字までです。',
            'author.required' => ':attributeは必須です。',
            'author.string' => ':attributeは文字列でなければなりません。',
            'author.max' => ':attributeは最大:max文字までです。',
            'content.required' => ':attributeは必須です。',
            'content.string' => ':attributeは文字列でなければなりません。',
            'content.max' => ':attributeは最大:max文字までです。',
            'is_published.boolean' => ':attributeは真偽値でなければなりません。',
        ];
    }

    public function attributes(): array {
        return [
            'title' => 'タイトル',
            'author' => '著者',
            'content' => '内容',
            'is_published' => '公開状態',
        ];
    }
}
