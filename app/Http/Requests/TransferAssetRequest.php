<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferAssetRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'to_room_id' => 'nullable|exists:rooms,id',
            'moved_by' => 'nullable|exists:users,id',
            'note' => 'nullable|string|max:1000',
        ];
    }
}
