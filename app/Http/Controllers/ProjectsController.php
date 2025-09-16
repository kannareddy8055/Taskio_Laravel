<?php

namespace App\Http\Controllers;
use App\Models\Projects;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
        $projects = Projects::all();
        return response()->json([
            'status' => "success",
            'projects' => $projects
        ], 200);
        } catch(Exception $e){
          return response()->json([
            "status" => "failure",
            "message" => $e->errors()
          ], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'title' => 'required|string|max:100',
            'description' => 'required|string'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => "fail",
                'message' => $validator->errors()
            ], 401);
        }

        $project = Projects::create($request->all());

        return response()->json([
            'status' => "success",
            'message' => "Project created successfully",
            'project' => $project
        ], 200);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Projects::find($id);
        if (!$project) {
            return response()->json([
                'status' => "failure",
                'message' => "Failed to get project",
            ], 401);
        }

        return response()->json([
            'status' => "success",
            'message' => "Successfully got project details",
            'data' => $project
        ], 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Projects::find($id);

        if(!$project){
            return response()->json([
                'status'=>'fail',
                'message'=>'failed to get project by id'
            ], 401);
        }
        
        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|required',
            'title' => 'sometimes|required|string|max:100',
            'description' => 'sometimes|required|string'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => "fail",
                'message' => $validator->errors()
            ], 401);
        }

        $project->update($request->all());

        return response()->json([
            'status'=>'success',
            'message'=>'Project updated successfully',
            'data'=>$project
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Projects::find($id);
        if(!$project){
            return response()->json([
                'status'=>'failure',
                'message'=>'Project not found'
            ],404);
        }

        $project->delete();

        return response()->json([
            'status'=>'success',
            'message'=>'Product successfully deleted'
        ], 200);
    
    }
}
