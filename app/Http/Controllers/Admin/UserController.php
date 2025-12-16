<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Repositories\Admin\UserRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    protected $UserRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->UserRepository = $userRepository;
    }

    public function create(Request $request)
    {
        return $this->UserRepository->createSingleUser($request);
    }

    public function createUser(Request $request)
    {
        return $this->UserRepository->createUser($request);
    }

    public function index(Request $request)
    {
        return $this->UserRepository->index($request);
    }

    public function edit($id)
    {
        return $this->UserRepository->edit($id);
    }

    public function store(UserRequest $request)
    {
        return $this->UserRepository->store($request);
    }

    // Guardians: download template and import
    public function downloadGuardianTemplate()
    {
        return $this->UserRepository->downloadGuardianTemplate();
    }

    public function importGuardians(Request $request)
    {
        return $this->UserRepository->importGuardians($request);
    }

    public function lockUser($id)
    {
        return $this->UserRepository->lockUser($id);
    }

    public function export(Request $request)
    {
        return $this->UserRepository->export($request);
    }

    public function newExport(Request $request)
    {
        return $this->UserRepository->newExport($request);
    }

    public function profile(Request $request)
    {
        return $this->UserRepository->profile($request);
    }

    public function print_form()
    {
        return $this->UserRepository->print_form();
    }
    public function print_result(Request $request)
    {
        return $this->UserRepository->print_result($request);
    }

    public function getListStatusStudent3Ben(Request $request)
    {
        return $this->UserRepository->getListStatusStudent3Ben($request);
    }

    /**
     * @author dev
     * Lấy token đăng nhập
     */
    public function getTokenLogin(Request $request)
    {
        return $this->UserRepository->getTokenLogin($request);
    }


    public function loginToUser($id)
    {
        return $this->UserRepository->loginToUser($id);
    }

    /**
     * Import users from excel file
     *
     * @param Request $request
     * @return mixed
     */
    public function importUsers(Request $request)
    {
        return $this->UserRepository->importUsers($request);
    }

    // Download user import template (.xlsx)
    public function downloadUserTemplate(Request $request)
    {
        return $this->UserRepository->downloadUserTemplate($request);
    }

    public function resetPassword(Request $request)
    {
        return $this->UserRepository->resetPassword($request);
    }

    public function changePassword(Request $request)
    {
        return $this->UserRepository->changePassword($request);
    }
}
