<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\PopupRepository;
use Illuminate\Http\Request;

class PopupController extends Controller
{
    public $popupRepository;
    public function __construct(PopupRepository $popupRepository) 
    {
        $this->popupRepository = $popupRepository;
    }

    public function index() 
    {
        return $this->popupRepository->index();
    }

    public function store(Request $request) 
    {
        return $this->popupRepository->store($request);
    }

    public function edit($id) 
    {
        return $this->popupRepository->edit($id);
    }

    public function delete($id) 
    {
        return $this->popupRepository->deletePopup($id);
    }

    public function getlistPopup(Request $request) 
    {
        return $this->popupRepository->getlistPopup($request);
    }
}