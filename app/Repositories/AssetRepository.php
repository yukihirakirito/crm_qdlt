<?php
namespace App\Repositories;

use App\Models\Asset;
use App\Repositories\BaseRepository;
use App\Repositories\Contracts\AssetRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AssetRepository extends BaseRepository implements AssetRepositoryInterface
{
    public function __construct(Asset $asset)
    {
        parent::__construct($asset);
    }

    public function getModel()
    {
        return Asset::class;
    }

    public function find(int $id): ?Asset
    {
        /** @var Asset|null $asset */
        $asset = parent::find($id);
        return $asset;
    }

     public function create(array $data): Asset
    {
        /** @var Asset $asset */
        $asset = $this->_model->create($data);
        return $asset;
    }

    public function update(int $id, array $data): bool
    {
        /** @var Asset|null $asset */
        $asset = $this->_model->find($id);
        if (! $asset) return false;
        return $asset->update($data);
    }

    public function delete(int $id): bool
    {
        /** @var Asset|null $asset */
        $asset = $this->_model->find($id);
        if (! $asset) return false;
        return (bool) $asset->delete();
    }

    public function paginate(int $perPage = 15, array $columns = ['*'], array $filters = []): LengthAwarePaginator
    {
    // Chuẩn hoá các filter
        $search = isset($filters['search']) ? trim($filters['search']) : null;
        $status  = $filters['status'] ?? null;
        $type_id = $filters['type'] ?? null;

        $query = $this->_model->with(['room' => function ($q) {
            $q->select('id', 'room_name');
        }]);
        
        $query->with(['assetType']);

        $query->when($search, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhereHas('room', function ($roomQ) use ($search) {
                        $roomQ->where('room_name', 'like', '%' . $search . '%');
                    });
            });
        });

        if (!is_null($status) && $status !== '') {
            $query->where('status', $status);
        }

        if (!is_null($type_id) && $type_id !== '') {
            $query->where('asset_type_id', $type_id);
        }

        $query->orderBy('created_at', 'desc');
        return $query->paginate($perPage, $columns);
    }

    public function findBySku(string $sku): ?Asset
    {
        return $this->_model->where('sku', $sku)->first();
    }

    public function updateLocation(int $id, ?int $roomId): bool
    {
        $asset = $this->_model->find($id);
        if (! $asset) return false;
        $asset->room_id = $roomId;
        return (bool)$asset->save();
    }

    public function getAssetByRoom(int $roomId): Collection
    {
        return $this->_model->with('assetType')->where('room_id', $roomId)->get();
    }
}
