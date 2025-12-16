<?php
namespace App\Repositories\Contracts;

use App\Models\AssetType;
use Illuminate\Pagination\LengthAwarePaginator;

interface AssetTypeRepositoryInterface
{
    public function all(array $columns = ['*']);
    public function paginate(int $perPage = 15, array $columns = ['*'], array $filters = []): LengthAwarePaginator;
    public function find(int $id): ?AssetType;
    public function create(array $data): AssetType;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
