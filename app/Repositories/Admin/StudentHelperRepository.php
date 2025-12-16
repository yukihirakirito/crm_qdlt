<?php

namespace App\Repositories\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Student\QnA\Category;
use App\Models\Student\QnA\QuestionnAnswer;
use App\Repositories\BaseRepository;
use Laravel\Socialite\Facades\Socialite;

class StudentHelperRepository extends BaseRepository
{
    /**
     * get model
     * @return string
     */
    public function getModel()
    {
        return QuestionnAnswer::class;
    }

    /**
     * get danh sách câu hỏi và trả lời
     *
     * @param  mixed $request {key - keyword, category_key - mã danh mục}
     * @return mixed $response
     */
    public function getQnA(Request $request)
    {
        try {
            $qna_query = QuestionnAnswer::query();
            $qna_query->join('qna_categories', 'qna_categories.key', '=', 'qna_question_answer.category_key');
            if (isset($request->category_key)) {
                if ($request->category_key != null && $request->category_key != "") {
                    $qna_query->where("qna_categories.key", "=", $request->category_key);
                }
            }

            if (isset($request->user_login)) {
                if ($request->user_login != null && $request->user_login != "") {
                    $qna_query->where(function ($query) use ($request) {
                        $query->orWhere("qna_question_answer.created_by", "LIKE", "%" . $request->user_login . "%")
                            ->orWhere("qna_question_answer.last_modifier", "LIKE", "%" . $request->user_login . "%");
                    });
                }
            }
            if (isset($request->status) && $request->status !== null && $request->status !== '') {
                $qna_query->where('qna_question_answer.is_display', '=', $request->status);
            }
            if (isset($request->keyword)) {
                if ($request->keyword != null && $request->keyword != "") {
                    $qna_query->whereRaw("MATCH (qna_question_answer.question,qna_question_answer.answer) AGAINST ('$request->keyword' IN NATURAL LANGUAGE MODE)");
                }
            }
            $number_per_page = 8;
            if (isset($request->number_per_page) && $request->number_per_page != null && $request->number_per_page > 0) {
                $number_per_page = $request->number_per_page;
            }
            $qna = $qna_query->select([
                'qna_question_answer.id',
                'qna_categories.name as category_name',
                'qna_categories.key as category_key',
                'qna_question_answer.question',
                'qna_question_answer.answer',
                'qna_question_answer.created_at',
                'qna_question_answer.updated_at',
                'qna_question_answer.is_display',
                'qna_question_answer.last_modifier',
                'qna_question_answer.created_by'
            ])
                ->orderBy('qna_question_answer.id', 'desc')
                ->paginate($number_per_page);
            return response($qna, 200);
        } catch (\Throwable $e) {
            error_log($e);
            Log::error('--error at RegisterOnlineService--');
            Log::error($e);
            Log::error('--registerOnlineService--');
            return response([], 500);
        }
    }

    /**
     * getCategory
     *
     * @param  mixed $request
     * @return void
     */
    public function getCategory(Request $request)
    {
        try {
            $category_query = Category::query();
            if (isset($request->keyword) && $request->keyword != null && $request->keyword != "") {
                $category_query->where("name", "LIKE", "%" . $request->keyword . "%");
            }
            $category = $category_query->select([
                'id',
                'key',
                'name',
            ])->paginate(10);
            return response($category, 200);
        } catch (\Throwable $e) {
            Log::error('--error at RegisterOnlineService--');
            Log::error($e);
            Log::error('--registerOnlineService--');
            return response([], 500);
        }
    }

    /**
     * tạo mới danh mục
     *
     * @param  mixed $request {name, key}
     * @return void
     */
    public function createCategory(Request $request)
    {
        try {
            $category = new Category();
            $category->key = $request->key;
            $category->name = $request->name;
            if ($category->save()) {
                return response(['status' => 'Create success'], 200);
            }
        } catch (\Throwable $e) {
            error_log($e);
            Log::error('--error at createCategory--');
            Log::error($e);
            Log::error('--createCategory--');
            return response('Fail', 500);
        }
    }

    /**
     * chỉnh sửa danh mục
     *
     * @param  mixed $request {name, key}
     * @param  integer $id {id của danh mục}
     * @return void
     */
    public function editCategory(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->key = $request->get('key');
            $category->name = $request->get('name');
            $category->save();
            return response(['status' => 'Update Success'], 200);
        } catch (\Throwable $e) {
            error_log($e);
            return response('Fail', 500);
        }
    }

    /**
     * xóa danh mục
     *
     * @param  integer $id
     * @return mixed $response
     */
    public function deleteCategory($id)
    {
        try {
            $category = Category::findOrFail($id);
            if (QuestionnAnswer::where('category_key', $category->key)->exists()) {
                return response(['status' => 0, 'message' => 'Tồn tại QnA được gắn với danh mục này'], 200);
            }
            $category->delete();
            return response(['status' => 1], 200);
        } catch (\Throwable $th) {
            Log::error(`--error at deleteCategory-- \n $th`);
            return response(['status' => 0], 500);
        }
    }

    /**
     * tạo mới câu hỏi và trả lời
     *
     * @param  mixed $request {question, answer, category_id}
     * @return mixed $response
     */
    public function createQnA(Request $request)
    {
        try {
            $user_login = auth()->user()->user_login;
            $qna = new QuestionnAnswer();
            $qna->question = $request->question;
            $qna->answer = $request->answer;
            $qna->category_key = $request->category_key;
            if (!isset($request->is_display) || $request->is_display == null) {
                $request->is_display = 0;
            }
            $qna->is_display = $request->is_display;
            $qna->created_by = $user_login;
            $qna->last_modifier = $user_login;
            if ($qna->save()) {
                return response(['status' => 'Create success'], 200);
            }
        } catch (\Throwable $e) {
            error_log($e);
            return response('Fail', 500);
        }
    }

    /**
     * chỉnh sửa câu hỏi và trả lời
     *
     * @param  mixed $request {question, answer, category_id}
     * @param  mixed $id {id câu hỏi và trả lời}
     * @return mixed $response
     */
    public function editQnA(Request $request, $id)
    {
        try {
            $qna = QuestionnAnswer::findOrFail($id);
            $qna->question = $request->question;
            $qna->answer = $request->answer;
            $qna->category_key = $request->category_key;
            $qna->is_display = $request->is_display;
            $qna->last_modifier = auth()->user()->user_login;
            $qna->save();
            return response(['status' => 'Update Success'], 200);
        } catch (\Throwable $e) {
            error_log($e);
            return response('Fail', 500);
        }
    }

    /**
     * xóa câu hỏi và trả lời
     *
     * @param  integer $id {id câu hỏi và trả lời}
     * @return mixed $response
     */
    public function deleteQnA($id)
    {
        $qna = QuestionnAnswer::findOrFail($id);
        $qna->delete();
        return response(['status' => 'Success'], 200);
    }
}
