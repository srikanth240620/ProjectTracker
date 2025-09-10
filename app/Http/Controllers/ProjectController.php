<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;


class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::select('*', DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date"))->orderby('id', 'desc')->get();
        return response()->json([
            'data' => $projects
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
            'project' => 'required|string|max:500|unique:project,project',
        ], [
            'project.unique' => 'Project name already exists!',
        ]);

        if ($validator->fails()) {
            return [
                'code' => 400,
                'message'  => $validator->errors()->first(),
            ];
        }

        $project = Project::updateOrCreate(
            ['id' => $request->edit_id],
            ['project' => $request->project]
        );

        $message = $request->edit_id > 0 ? 'updated' : 'created';

        return [
            'code' => 200,
            'message'  => 'Project ' . $message . ' successfully',
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {


        $task =  DB::table('task')->where('project_id', $project->id)->count();
        if ($task > 0) {
            return response()->json([
                'code' => 400,
                'message' => 'Project delete failed: existing tasks must be removed first.'
            ]);
        }

        $project->delete();
        return response()->json([
            'code' => 200,
            'message' => 'Project deleted successfully'
        ]);
    }
}
