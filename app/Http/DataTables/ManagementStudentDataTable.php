<?php

namespace App\Http\DataTables;

use Carbon\Carbon;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ManagementStudentDataTable extends DataTable
{
    protected $only = [
        'id',
        'actor',
        'log_time',
        'description',
        'subject_code',
        'group_name',
        'brief',
        'from_ip',
        'relation_login',
    ];

    protected $columns = [
        'group_name',
        'subject_code',
        'log_time'
    ];

    /**
     * Apply filters directly to the query builder
     */
    public function filter($query)
    {
        $author = request('author', null);
        $subjectCode = request('subject_code', null);
        $relationLogin = request('relation_login', null);
        $termId = request('term_id', null);
        // DataTables sends search.value — handle safely
        $search = data_get(request()->input('search', []), 'value', null);
        $search = is_string($search) ? trim($search) : null;

        if ($author !== null && $author != -1) {
            $query->where('system_log.actor', $author);
        }

        if ($relationLogin !== null && $relationLogin != -1) {
            $query->where('system_log.relation_login', $relationLogin);
        }

        if ($subjectCode) {
            $query->where('list_group.psubject_code', $subjectCode);
        }

        if ($termId) {
            $query->where('list_group.pterm_id', $termId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('list_group.group_name', 'LIKE', "%{$search}%")
                  ->orWhere('system_log.description', 'LIKE', "%{$search}%")
                  ->orWhere('system_log.brief', 'LIKE', "%{$search}%");
            });
        }

        return $query;
    }

    public function build()
    {
        try {
            $query = SystemLog::select([
                'system_log.id',
                'system_log.actor',
                'system_log.log_time',
                'system_log.description',
                'system_log.object_id',
                'system_log.brief',
                'system_log.from_ip',
                'system_log.relation_login',
                'list_group.group_name',
                'list_group.psubject_code as subject_code',
            ])
            ->join('list_group', 'list_group.id', '=', 'system_log.object_id')
            ->whereIn('system_log.brief', ['remove member', 'add member', 'change member']);

            $datatable = DataTables::of($query);

            // apply filters (this callback receives the query builder)
            $datatable->filter(function ($q) {
                $this->filter($q);
            });

            $datatable->only($this->only);
            $datatable->rawColumns($this->columns);

            $datatable->addColumn('group_name', function($node) {
                if ($node->object_id) {
                    return "<a target='_blank' href=\"" . route('admin.group.index.edit', ['id' => $node->object_id]) . "\">"
                        . e($node->group_name) . " ({$node->object_id})</a>";
                }
                return "--";
            });

            $datatable->addColumn('subject_code', function($node) {
                return $node->subject_code ? e($node->subject_code) : '--';
            });

            $datatable->addColumn('log_time', function($node) {
                // parse safely; handle nulls
                try {
                    $dt = $node->log_time ? Carbon::parse($node->log_time) : null;
                    $style = ($node->brief ?? '') !== 'remove member' ? 'text-success' : 'text-danger';
                    return $dt ? "<b class='$style'>" . $dt->format("d/m/Y (H:i:s)") . "</b>" : '--';
                } catch (\Throwable $e) {
                    // fallback if parse fails
                    return "--";
                }
            });

            // return the datatable instance — caller can ->toJson() or ->make(true)
            return $datatable;
        } catch (\Throwable $th) {
            Log::error($th);
            return $th;
        }
    }
}
