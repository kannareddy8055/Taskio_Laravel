<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Tasks;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Tasks::all();
        if(!$tasks){
            return response()->json([
                'status' => 'fail',
                'message' => 'Failed to get tasks'
            ], 401);
        };

        return response()->json([
            'status' => 'success',
            'message' => 'Tasks got successfully',
            'tasks' => $tasks
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
        'is_completed' => 'required|boolean',
        'project_id' => 'required|exists:projects,id',
        ]);

    

        if($validator->fails()){
            return response()->json([
                'status' => 'failed',
                'error' => $validator->errors()
            ], 401);
        }

        $task = Tasks::create($validator->validated());
        
        return response()->json([
            'status' => 'success',
            'message' => 'New task created successfully',
            'task' => $task
        ], 200);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $tasks = Tasks::where("project_id", $id)->get();

    if ($tasks->isEmpty()) {
        return response()->json([
            'status' => 'failed',
            'message' => 'No tasks found for this project ID'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Tasks fetched successfully',
        'tasks' => $tasks
    ], 200);
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Tasks::find($id);

        if (!$task){
            return response()->json([
                'status' => 'fail',
                'message' => 'Task not found with id for update'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'project_id' => 'sometimes|required',
            'title' => 'sometimes|required|max:150',
            'is_completed' => 'sometimes|required|boolean'
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 'fail',
                'error' => $validator->errors()
            ], 401);
        }

        $task->update($request->all());

        return response().json([
            'status' => 'success',
            'message' => 'Task updated successfully',
            'task' => $task
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Tasks::find($id);
        if (!$task){
            return response()->json([
                'status' => 'failed',
                'message' => 'Task not found with id for delete'
            ], 401);
        }

        $task->delete(); 
        
        return response()->json([
            'status' => 'success',
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
