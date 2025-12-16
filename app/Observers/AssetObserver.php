<?php

namespace App\Observers;

use App\Models\Asset;
use App\Models\AssetLog;
use App\Models\AssetMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AssetObserver
{
    protected function makeLog(Asset $asset, string $action, array $changes = null, array $original = null, string $note = null, AssetMovement $movement = null)
    {
        $user = Auth::user();
        $log = AssetLog::create([
            'asset_id' => $asset->id,
            'action' => $action,
            'user_id' => $user ? $user->id : null,
            'changes' => $changes ? $changes : null,
            'original' => $original ? $original : null,
            'ip' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
            'note' => $note,
            'movement_log_id' => $movement ? $movement->id : null,
        ]);
        return $log;
    }

    /**
     * Handle the Asset "created" event.
     *
     * @param  \App\Models\Asset  $asset
     * @return void
     */
    public function created(Asset $asset)
    {
        $this->makeLog($asset, 'create', $asset->getChanges(), $asset->getOriginal(), 'Tạo tài sản.');
    }

    /**
     * Handle the Asset "updated" event.
     *
     * @param  \App\Models\Asset  $asset
     * @return void
     */
    public function updated(Asset $asset)
    {
        $action = 'update';
        $action_log = "Cập nhật thông tin tài sản"; 
        $movementLog = null;
        if ($asset->wasChanged('room_id')) { 
            $action = 'relocate'; 
            $action_log = "Di chuyển tài sản từ phòng {$asset->room_id} đến phòng {$asset->room_id}"; 
            $movementLog = $this->relocated($asset, $action_log); 
        }
        $this->makeLog($asset, $action, $asset->getChanges(), $asset->getOriginal(), $action_log, $movementLog);
    }

    /**
     * Handle the Asset "deleted" event.
     *
     * @param  \App\Models\Asset  $asset
     * @return void
     */
    public function deleted(Asset $asset)
    {
        $this->makeLog($asset, 'delete', $asset->getChanges(), $asset->getOriginal(), 'Xóa tài sản.');
    }

    /**
     * Handle the Asset "restored" event.
     *
     * @param  \App\Models\Asset  $asset
     * @return void
     */
    public function restored(Asset $asset)
    {
        $this->makeLog($asset, 'restore', $asset->getChanges(), $asset->getOriginal(), 'Khôi phục tài sản.');
    }

    /**
     * Handle the Asset "force deleted" event.
     *
     * @param  \App\Models\Asset  $asset
     * @return void
     */
    public function forceDeleted(Asset $asset)
    {
        $this->makeLog($asset, 'forceDelete', $asset->getChanges(), $asset->getOriginal(), 'Xóa vĩnh viễn tài sản.');
    }

    public function relocated(Asset $asset, $action_log)
    {
        $user = Auth::user();
        $note = Request::input('note') ?? $action_log; 
        // create movement history
        $log = AssetMovement::create([
            'asset_id' => $asset->id,
            'from_room_id' => $asset->room_id,
            'to_room_id' => $asset->room_id,
            'moved_by' => $user->user_login,
            'moved_at' => now(),
            'note' => $note,
        ]);
        return $log;
    }
}
