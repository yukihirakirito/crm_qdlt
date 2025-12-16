<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssetTypeRequest;
use App\Repositories\Contracts\AssetTypeRepositoryInterface;
use App\Utils\ResponseBuilder;
use Illuminate\Support\Facades\Log;

class AssetTypeController extends Controller
{
    protected AssetTypeRepositoryInterface $repo;
    public function __construct(AssetTypeRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }
    
    public function index()
    {
        return view('admin_v1.assets.asset_types');
    }

    public function paginate(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $assetTypes = $this->repo->paginate($perPage, ['*'], $request->all());
        $assetTypes->transform(function ($assetType) {
            $assetType->assets_count = $assetType->assets()->count();
            return $assetType;
        });
        return ResponseBuilder::success($assetTypes);
    }
    public function create(StoreAssetTypeRequest $request)
    {
        try {
            $data = $request->validated();
            $assetType = $this->repo->create($data);
            return ResponseBuilder::success($assetType);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Tạo loại tài sản thất bại');
        }
    }
    public function update(StoreAssetTypeRequest $request)
    {
        try {
            $updateId = $request->id;
            $data = $request->validated();
            $assetType = $this->repo->update($updateId, $data);
            return ResponseBuilder::success($assetType);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Cập nhật loại tài sản thất bại');
        }
    }
    public function delete($id)
    {
        try {
            $delete = $this->repo->delete($id);
            return ResponseBuilder::success($delete);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Xóa loại tài sản thất bại');
        }
    }

}