<?php
namespace App\Repositories\Contracts;

use App\Models\Asset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface AssetRepositoryInterface
{
    public function all(array $columns = ['*']);
    public function paginate(int $perPage = 15, array $columns = ['*'], array $filters = []): LengthAwarePaginator;
    public function find(int $id): ?Asset;
    public function findBySku(string $sku): ?Asset;
    public function create(array $data): Asset;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function updateLocation(int $id, ?int $roomId): bool;
    public function getAssetByRoom(int $roomId): Collection;
}
