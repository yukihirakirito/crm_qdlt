<?php
namespace App\Repositories\Admin;

use App\Models\Fu\UserLevel;
use App\Repositories\BaseRepository;

class UserLevelRepository extends BaseRepository
{

    /**
     * get model
     * @return string
     */
    public function getModel()
    {
        return UserLevel::class;
    }
}
