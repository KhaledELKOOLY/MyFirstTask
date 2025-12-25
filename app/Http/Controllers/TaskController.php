<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Summary of protected fillable array
     */

    public function index()
    {
        $tasks = Task::all();

        return response()->json([
            'status' => true,
            'message' => 'Successfully.',
            'data'=> $tasks,
        ]);
    }



    public function show($id)
    {
        $task = Task::find($id);

        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $task,
        ]);
    }



}
