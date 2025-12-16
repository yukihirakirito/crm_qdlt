<?php
namespace App\Http\Requests;

use App\Utils\ResponseBuilder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class StoreAssetTypeRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'description' => 'required|string',
        ];
    }
    public function attributes()
    {
        return [
            'name' => 'Tên loại tài sản',
            'code' => 'Mã loại tài sản',
            'description' => 'Mô tả',
        ];
    }
    
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(ResponseBuilder::Fail($validator->errors(), null, 422));
    }
}
