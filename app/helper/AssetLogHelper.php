<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\AssetLog;

class AssetLogHelper
{
    /**
     * Ghi log thao tác tài sản
     *
     * @param  string  $action  // ví dụ: 'create', 'update', 'delete', 'transfer'
     * @param  mixed   $asset   // object hoặc id tài sản
     * @param  array   $changes // các thay đổi hoặc thông tin thêm
     * @return void
     */
    public static function record($action, $asset, $changes = [])
    {
        try {
            $user = Auth::user();

            // Nếu $asset là id thì tìm object
            $assetId = is_object($asset) ? $asset->id : $asset;

            // Ghi vào database (nếu có model AssetLog)
            AssetLog::create([
                'asset_id'   => $assetId,
                'user_id'    => $user ? $user->id : null,
                'action'     => $action,
                'changes'    => json_encode($changes, JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
            ]);

            // Ghi thêm vào file log Laravel
            Log::info("[ASSET] {$action}", [
                'asset_id' => $assetId,
                'user' => $user ? $user->user_name ?? $user->name : 'System',
                'changes' => $changes,
            ]);
        } catch (\Throwable $th) {
            Log::error('AssetLogHelper::record failed', [
                'error' => $th->getMessage(),
                'action' => $action,
                'asset' => $asset,
            ]);
        }
    }
}
