<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $task_query = DB::table('task');

        if (auth()->user()->role != 1) {
            $project = $task_query->where('user_id', auth()->user()->id);
        }

        $project = DB::table('project')->count();
        $task = $task_query->select(
            DB::raw("SUM(CASE WHEN status != 'Done' THEN 1 ELSE 0 END) as pending_count"),
            DB::raw("SUM(CASE WHEN status = 'Done' THEN 1 ELSE 0 END) as done_count"),
            DB::raw("SUM(CASE WHEN due_date < user_date and status = 'Done' THEN 1 ELSE 0 END) as due_count")
        )->first();

        return view('home', ['project' => $project, 'task' => $task]);
    }
}
