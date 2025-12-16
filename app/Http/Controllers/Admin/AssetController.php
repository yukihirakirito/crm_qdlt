<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssetRequest;
use App\Models\AssetLog;
use App\Models\AssetType;
use App\Repositories\Contracts\AssetRepositoryInterface;
use App\Utils\ResponseBuilder;
use Illuminate\Support\Facades\Log;

class AssetController extends Controller
{
    protected AssetRepositoryInterface $repo;

    public $statusList = [
        ['code' => 'available', 'name' => 'Sẵn sàng'],
        ['code' => 'in_use', 'name' => 'Đang sử dụng'],
        ['code' => 'maintenance', 'name' => 'Bảo trì'],
        ['code' => 'damaged', 'name' => 'Đã hỏng'],
        ['code' => 'disposed', 'name' => 'Đã thanh lý'],
    ];

    public function __construct(AssetRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        return view('admin_v1.assets.index');
    }

    public function showHistory()
    {
        return view('admin_v1.assets.log');
    }

    public function getListAsset(Request $request)
    {
        $filters = $request->all();
        $perPage = $request->get('per_page', 10);
        $assets = $this->repo->paginate($perPage, ['*'], $filters);
        return ResponseBuilder::success($assets);
    }
    
    public function getListAssetType()
    {
        $assetTypes = AssetType::orderBy('name')->get();
        return ResponseBuilder::success($assetTypes);
    }

    public function create(StoreAssetRequest $request)
    {
        $data = $request->validated();
        $data['sku'] = $data['sku'] ?? 'RD-'.$this->generateMaterialCode();
        $asset = $this->repo->create($data);
        return ResponseBuilder::success($asset);
    }

    public function show($id)
    {
        $asset = $this->repo->find($id);
        abort_if(!$asset, 404);
        return view('assets.show', compact('asset'));
    }

    public function edit($request)
    {
        $id = $request->id;
        $asset = $this->repo->find($id);
        $ok = $this->repo->update($id, $request->validated());
        if (!$ok) return ResponseBuilder::Fail('Cập nhật thất bại');
        return ResponseBuilder::success($asset);
    }

    public function update(Request $request)
    {
        try {
            $id = $request->id;
            $edit = $this->repo->update($id, $request->all());
            if (!$edit) return ResponseBuilder::Fail('Cập nhật thất bại');
            return ResponseBuilder::success($edit);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Cập nhật thất bại');
        }
    }

    public function destroy($id)
    {
        $this->repo->delete($id);
        return ResponseBuilder::success('Xoá tài sản thành công!');
    }
    
    public function getLogs(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $logs = AssetLog::query()
        ->with(['logMovement' => function ($query) {
            $query->select([
                    'asset_movements.*',
                    'or.room_name as old_room_name',
                    'nr.room_name as new_room_name',
                ])
                ->leftJoin('room as or', 'or.id', 'asset_movements.from_room_id')
                ->leftJoin('room as nr', 'nr.id', 'asset_movements.to_room_id');
        }])        
        ->with(['asset' => function($qr) use ($request) {
            $qr->select([
                'assets.*',
                'room.room_name as room_name',
            ])
            ->leftJoin('room', 'room.id', 'assets.room_id');
        }])
        ->with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $logs->whereHas('asset', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('action')) {
            $logs->where('action' , $request->action);
        }

        if ($request->filled('status')) {
            $logs->whereHas('asset', function ($query) use ($request) {
                $query->where('status', $request->status);
            });
        }

        if ($request->filled('dateFrom')) {
            $logs->whereDate('created_at', '>=', $request->dateFrom);
        }

        if ($request->filled('dateTo')) {
            $logs->whereDate('created_at', '<=', $request->dateTo);
        }

        $logs->orderBy('created_at', 'desc');
        $logs = $logs->paginate($perPage);
        
        return ResponseBuilder::success($logs);
    }

    function generateMaterialCode($prefix = 'VT', $length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        $year = date('Y'); 

        return "{$prefix}-{$year}-{$randomString}";
    }

    public function getStatusList()
    {
        return ResponseBuilder::success($this->statusList);
    }

    public function transferAsset(Request $request)
    {
        try {
            $id = intval($request->asset_id);
            $newRoomId = intval($request->new_room_id);
            $update = $this->repo->updateLocation($id, $newRoomId);
            if (!$update) return ResponseBuilder::Fail('Chuyển phòng thất bại');
            return ResponseBuilder::success($id);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Chuyển phòng thất bại');
        }
    }

    public function getAssetByRoom(Request $request)
    {
        $room_id = $request->room_id;
        try {
            $assets = $this->repo->getAssetByRoom($room_id);
            return ResponseBuilder::success($assets);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Lấy tài sản thất bại');
        }
    }
}
