<?php

namespace App\Repositories\Admin;

use App\Models\Brand;
use App\Models\Dra\CurriCulum;
use App\Models\Fu\ActionLog;
use App\Repositories\BaseRepository;
use App\Utils\ResponseBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MajorRepository extends BaseRepository
{
    public function getModel()
    {
        return Brand::class;
    }

    public function list(Request $request) {
        try {
            $major_filter = Arr::get($request->all(), 'major');
            $education_system_filter = Arr::get($request->all(), 'education_system');
            $education_systems = config('education_system')->education_systems;
            $list_brand = Brand::select([
                'education_system',
                'major as nganh',
                'major_code as ma_nganh',
            ])
            ->where('brand.major_code', '!=', "")
            ->where('brand.specialized_code', '!=', "")
            ->when($education_system_filter, function ($query) use ($education_system_filter) {
                return $query->where('brand.education_system', $education_system_filter);
            })
            ->groupBy('ma_nganh','education_system')->orderBy('id')->get()->toArray();
            
            $list_specialized = Brand::select([
                'education_system',
                'major as nganh',
                'major_code as ma_nganh',
                'brand.name as chuyen_nganh',
                DB::raw('CONCAT(brand.major_code, "-",brand.specialized_code) AS ma_chuyen_nganh')
            ])
            ->where('brand.major_code', '!=', "")
            ->where('brand.specialized_code', '!=', "")
            ->when($education_system_filter, function ($query) use ($education_system_filter) {
                return $query->where('brand.education_system', $education_system_filter);
            })
            ->groupBy('ma_chuyen_nganh','education_system')->orderBy('brand.name')->get()->toArray();
            
            $list_sub_specialized = Brand::select([
                'brand.id',
                'brand.code',
                'brand.education_system',
                'brand.major as nganh',
                'brand.major_code as ma_nganh',
                'brand.name as chuyen_nganh',
                DB::raw('CONCAT(brand.major_code, "-", brand.specialized_code) AS ma_chuyen_nganh'),
                'brand.description AS chuyen_nganh_hep',
                DB::raw('(
                    CASE 
                        WHEN (brand.sub_specialized_code IS NOT NULL) THEN CONCAT(brand.major_code, "-",brand.specialized_code, "-", brand.sub_specialized_code)
                        ELSE ""
                    END) AS ma_chuyen_nganh_hep'
                ),
            ])
            ->where('brand.major_code', '!=', "")
            ->where('brand.specialized_code', '!=', "")
            ->when($major_filter, function ($query) use ($major_filter) {
                return $query->where('brand.major_code', $major_filter);
            })
            ->when($education_system_filter, function ($query) use ($education_system_filter) {
                return $query->where('brand.education_system', $education_system_filter);
            })
            ->orderBy('brand.major_code')->get()->toArray();

            return ResponseBuilder::Success([
                'education_systems' => $education_systems,
                'list_brand' => $list_brand, 
                'list_specialized' => $list_specialized, 
                'list_sub_specialized' => $list_sub_specialized
            ]);
        } catch (\Throwable $th) {
            Log::error("getNewestBrandList at line : " . $th->getLine() . "\n" . $th->getMessage());
            return ResponseBuilder::Fail('Lỗi lấy danh sách ngành', null, 500);
        }
    }

    public function createMajor(Request $request) {
        try {
            $rules = [
                'education_system' => 'required|string|max:5',
                'major' => 'required|string|max:10',
                'major_name' => 'required|string|max:255',
                'specialized' => 'required|string|max:10',
                'specialized_name' => 'required|string|max:255',
                'sub_specialized' => 'nullable|string|max:10',
                'sub_specialized_name' => 'nullable|string|max:255',
            ];

            $messages = [
                'education_system.required' => 'Hệ đào tạo không được để trống',
                'major.required' => 'Mã ngành không được để trống',
                'major_name.required' => 'Tên ngành không được để trống',
                'specialized.required' => 'Mã chuyên ngành không được để trống',
                'specialized_name.required' => 'Tên chuyên ngành không được để trống',
                
                'major.string' => 'Mã ngành phải là chuỗi',
                'major_name.string' => 'Tên ngành phải là chuỗi',
                'specialized.string' => 'Mã chuyên ngành phải là chuỗi',
                'specialized_name.string' => 'Tên chuyên ngành phải là chuỗi',
                'sub_specialized.string' => 'Mã chuyên ngành hẹp phải là chuỗi',
                'sub_specialized_name.string' => 'Tên chuyên ngành hẹp phải là chuỗi',

                'major.max' => 'Mã ngành không được vượt quá 2 ký tự',
                'major_name.max' => 'Tên ngành không được vượt quá 255 ký tự',
                'specialized.max' => 'Mã chuyên ngành không được vượt quá 2 ký tự',
                'specialized_name.max' => 'Tên chuyên ngành không được vượt quá 255 ký tự',
                'sub_specialized.max' => 'Mã chuyên ngành hẹp không được vượt quá 2 ký tự',
                'sub_specialized_name.max' => 'Tên chuyên ngành hẹp không được vượt quá 255 ký tự',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                // Chuyển đổi lỗi thành một chuỗi đơn giản
                $errorMessages = [];
                foreach ($validator->errors()->all() as $error) {
                    $errorMessages[] = $error;
                }
                $errorString = implode("\n", $errorMessages);
                return ResponseBuilder::Fail($errorString, null, 422);
            }

            $education_system = $request->input('education_system');
            $major = $request->input('major_name');
            $major_code = strtoupper($request->input('major'));
            $specialized_name = $request->input('specialized_name');
            $specialized_code = strtoupper($request->input('specialized'));  
            $sub_specialized_code = $request->input('sub_specialized') ? strtoupper($request->input('sub_specialized')) : null;
            $description = $request->input('sub_specialized_name');
            if ($sub_specialized_code == null) {
                $code = $education_system . '-' . $major_code . '-' . $specialized_code;
            } else {
                $code = $education_system . '-' . $major_code . '-' . $specialized_code . '-' . $sub_specialized_code;
            }

            $checkMajor = Brand::where('education_system', $education_system)
                ->where('major_code', $major_code)
                ->where('specialized_code', $specialized_code)
                ->where('sub_specialized_code', $sub_specialized_code)
                ->exists();

            if ($checkMajor) {
                return ResponseBuilder::Fail('Ngành đã tồn tại', null, 400);
            }

            $major = Brand::create([
                'code' => $code,
                'education_system' => $education_system,
                'major' => $major,
                'major_code' => $major_code,
                'name' => $specialized_name,
                'specialized_code' => $specialized_code,
                'description' => $description,
                'sub_specialized_code' => $sub_specialized_code,
            ]);

            ActionLog::create([
                'object' => 'brand',
                'auth' => auth()->user()->user_login,
                'action' => 'create',
                'description' => "Tài khoản " . auth()->user()->user_login . " tạo mới ngành học $code",
                'object_id' => ($parentUser->id ?? ""),
                'data_changed' => json_encode([
                    'education_system' => $education_system,
                    'code' => $code,
                    'nganh' => $major,
                    'ma_nganh' => $major_code,
                    'chuyen_nganh' => $specialized_name,
                    'ma_chuyen_nganh' => $specialized_code,
                    'chuyen_nganh_hep' => $description,
                    'ma_chuyen_nganh_hep' => $sub_specialized_code,
                ]),
                'ip' => $request->getClientIp(),
            ]);
            
            return ResponseBuilder::Success($major);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Lỗi tạo mới ngành', null, 500);
        }
    }
    
    
    public function deleteMajor($id)
    {
        try {
            $major = Brand::find($id);
            if (!$major) {
                return ResponseBuilder::Fail('Không tìm thấy dữ liệu ngành.', null, 404);
            }
            $checkCurriCulum = CurriCulum::where('brand_code', $major->code)->exists();
            if ($checkCurriCulum) {
                return ResponseBuilder::Fail('Ngành đang được sử dụng, vui lòng liên hệ IT để xử lý.', null, 400);
            }
            $major->delete();
            ActionLog::create([
                'object' => 'brand',
                'auth' => auth()->user()->user_login,
                'action' => 'delete',
                'description' => "Tài khoản " . auth()->user()->user_login . " xóa ngành học $major->code",
                'object_id' => $major->id,
                'data_changed' => json_encode([
                    'code' => $major->code,
                    'nganh' => $major->major,
                    'ma_nganh' => $major->major_code,
                    'chuyen_nganh' => $major->name,
                    'ma_chuyen_nganh' => $major->specialized_code,
                    'chuyen_nganh_hep' => $major->description,
                    'ma_chuyen_nganh_hep' => $major->sub_specialized_code,
                ]),
                'ip' => request()->getClientIp(),
            ]);
            return ResponseBuilder::Success($major);
        } catch (\Throwable $th) {
            Log::error($th);
            return ResponseBuilder::Fail('Thất bại! Có lỗi xảy ra', null, 500);
        }   
    }
    
}
