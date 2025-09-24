<?php

namespace App\Http\Controllers;

use App\Http\Requests\Engineer\StoreEngineerRequest;
use App\Http\Requests\Engineer\UpdateEngineerRequest;
use App\Models\Engineer;
use Illuminate\Http\Request;

class EngineerController extends Controller
{
    public function index()
    {
        $engineers = Engineer::with('team')->get();

        if ($engineers->isEmpty()) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Engineers found successfully.',
            'data'    => $engineers
        ]);
    }

    public function show($id)
    {
        $engineer = Engineer::with('team')->find($id);

        if (!$engineer) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Engineer found successfully.',
            'data'    => $engineer
        ]);
    }

    public function create(StoreEngineerRequest $request)
    {
        $validate = $request->validated();

        $engineer = Engineer::create([
            'name'    => $validate['name'],
            'phone'   => $validate['phone'],
            'mail'    => $validate['mail'],
            'id_team' => $validate['id_team']
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Engineer created successfully.',
            'data'    => $engineer
        ], 201);
    }

    public function update(UpdateEngineerRequest $request, $id)
    {
        $engineer = Engineer::find($id);

        if(!$engineer)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Record not found.',
                'data'    => []
            ],404);
        }

        $validate = $request->validated();

        $engineer->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Engineer updated successfully',
            'data'    => $engineer
        ]);
    }

    public function delete($id)
    {
        $engineer = Engineer::find($id);

        if (!$engineer) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.',
                'data'    => []
            ], 404);
        }

        $engineer->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Engineer deleted successfully.'
        ]);
    }
}
