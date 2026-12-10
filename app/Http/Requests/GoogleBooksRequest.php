<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GoogleBooksRequest extends FormRequest
{
    /**
     * リクエストを許可するか判定
     *
     * @return bool リクエストの許可結果
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * ルートパラメータのISBNをバリデーション対象に追加する。
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'isbn' => $this->route('isbn'),
        ]);
    }

    /**
     * バリデーションルールを定義
     *
     * @return array バリデーションルールの配列
     */
    public function rules(): array
    {
        return [
            'isbn' => ['string', 'size:13'],
        ];
    }

    /**
     * バリデーションエラーメッセージを定義
     *
     * @return array バリデーションエラーメッセージの配列
     */
    public function messages(): array
    {
        return [
            'isbn.size' => 'ISBNは13桁で入力してください。',
        ];
    }

    /**
     * バリデーション失敗時にJSONエラーを返す。
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'error' => $validator->errors()->first(),
            ], 422)
        );
    }
}
