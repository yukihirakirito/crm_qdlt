<?php
namespace App\Http\Requests;

use App\Utils\ResponseBuilder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class StoreAssetRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'sku' => 'max:100|unique:assets,sku',
            'asset_type_id' => 'required|exists:asset_types,id',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'required|numeric|min:0',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
            'room_id' => 'nullable|exists:room,id',
            'status' => 'required|in:available,in_use,maintenance,disposed',
            'note' => 'nullable|string',
            'status' => 'required|in:available,in_use,maintenance,disposed',
        ];
    }
    public function attributes()
    {
        return [
            'name' => 'Tên tài sản',
            'sku' => 'Mã vật tư',
            'asset_type_id' => 'Loại tài sản',
            'purchase_date' => 'Ngày mua',
            'purchase_price' => 'Giá mua',
            'depreciation_rate' => 'Khấu hao',
            'room_id' => 'Phòng',
            'status' => 'Trạng thái',
            'note' => 'Ghi chú',
        ];
    }
    
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(ResponseBuilder::Fail($validator->errors(), null, 422));
    }
}
