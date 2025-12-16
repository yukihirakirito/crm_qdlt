<?php

namespace App\Http\Controllers\Admin;

use App\Http\Lib;
use App\Http\Requests\Admin\PermissionRequest;
use App\Repositories\Admin\PermissionRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PermissionController extends Controller
{
    protected $permissionRepository;
    public function __construct(PermissionRepository $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
    }

    public function index()
    {
        return $this->permissionRepository->index();
    }

    public function store(PermissionRequest $request)
    {
        return $this->permissionRepository->store($request);
    }

    public function edit($id)
    {
        return $this->permissionRepository->edit($id);
    }

    public function delete(Request $request)
    {
        return $this->permissionRepository->deletePermission($request);
    }
}
