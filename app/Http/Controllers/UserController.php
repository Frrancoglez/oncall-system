<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Records found successfully.',
            'data'    => $users
        ]);
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'User found successfully.',
            'data'    => $user
        ]);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::find($id);

        if(!$user)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Record not found.',
                'data'    => []
            ],404);
        }

        $validate = $request->validated();

        $user->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User updated successfully.',
            'data'    => $user
        ]);
    }

    public function delete($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'User deleted successfully.',
            'data'    => $user
        ]);
    }
}
