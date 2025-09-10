<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $query = Task::join('project', 'project.id', '=', 'task.project_id')
            ->join('users', 'users.id', '=', 'task.user_id');
        if (auth()->user()->role != 1) {
            $query = $query->where('task.user_id', auth()->user()->id);
        }

        $task = $query->select('task.*', 'project.project', 'users.name as user_name', DB::raw("DATE_FORMAT(due_date, '%d-%m-%Y') as due_date"), 'due_date as format_due_date', DB::raw("DATE_FORMAT(user_date, '%d-%m-%Y') as user_date"))
            ->orderby('task.id', 'desc')->get();
        return response()->json([
            'data' => $task
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task' => 'required|string|max:500',
            'user_id' => 'required',
            'project_id' => 'required',
            'due_date' => 'required',
        ]);

        if ($validator->fails()) {
            return [
                'code' => 400,
                'message'  => $validator->errors()->first(),
            ];
        }

        $data = [
            'project_id' => $request->project_id,
            'user_id' => $request->user_id,
            'task' => $request->task,
            'due_date' => $request->due_date,
        ];

        if (!$request->edit_id) {
            $data['status'] = 'To Do';
        }


        $project = Task::updateOrCreate(
            ['id' => $request->edit_id],
            $data
        );

        $message = $request->edit_id > 0 ? 'updated' : 'created';

        return [
            'code' => 200,
            'message'  => 'Tasks ' . $message . ' successfully',
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json([
            'code' => 200,
            'message' => 'Task deleted successfully'
        ]);
    }

    public function user_tasks(Request $request)
    {

        $project = Task::where('id', $request->edit_id)->update(['status' => $request->status, 'user_date' => date('Y-m-d')]);

        return response()->json([
            'code' => 200,
            'message' => 'Task status updated successfully'
        ]);
    }
}
