<?php
namespace App\Repositories;

use App\Models\AssetType;
use App\Repositories\BaseRepository;
use App\Repositories\Contracts\AssetTypeRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AssetTypeRepository extends BaseRepository implements AssetTypeRepositoryInterface
{
    public function __construct(AssetType $assetType)
    {
        parent::__construct($assetType);
    }

    public function getModel()
    {
        return AssetType::class;
    }

    public function find(int $id): ?AssetType
    {
        /** @var AssetType|null $assetType */
        $asset = parent::find($id);
        return $asset;
    }

     public function create(array $data): AssetType
    {
        /** @var AssetType $assetType */
        $assetType = $this->_model->create($data);
        return $assetType;
    }

    public function update(int $id, array $data): bool
    {
        /** @var AssetType|null $assetType */
        $assetType = $this->_model->find($id);
        if (! $assetType) return false;
        return $assetType->update($data);
    }

    public function delete(int $id): bool
    {
        /** @var AssetType|null $assetType */
        $assetType = $this->_model->find($id);
        if (! $assetType) return false;
        return (bool) $assetType->delete();
    }

    public function paginate(int $perPage = 10, array $columns = ['*'], array $filters = []): LengthAwarePaginator
    {
        $search = isset($filters['search']) ? trim($filters['search']) : null;
        $sort_by = isset($filters['sort_by']) ? $filters['sort_by'] : 'id';
        $sort_order = isset($filters['sort_order']) ? $filters['sort_order'] : 'asc';
        $per_page = isset($filters['per_page']) ? $filters['per_page'] : $perPage;

        return $this->_model
        ->select($columns)
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('code', 'like', '%' . $search . '%');
        })
        ->orderBy($sort_by, $sort_order)
        ->paginate($per_page);
    }


}
