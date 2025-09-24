<?php

namespace App\Http\Controllers;

use App\Http\Requests\Team\StoreTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Models\Team;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();

        if ($teams->isEmpty()) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records, found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Teams founds successfully.',
            'data'    => $teams
        ]);
    }

    public function show($id)
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Team found successfully.',
            'data'    => $team
        ]);
    }

    public function create(StoreTeamRequest $request)
    {
        $validate = $request->validated();

        $team = Team::create([
            'name' => $validate['name']
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Team created successfully.',
            'data'    => $team
        ]);
    }

    public function update(UpdateTeamRequest $request, $id)
    {
        $team = Team::find($id);

        if(!$team)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Record not found.',
                'data'    => []
            ], 404);
        }

        $validate = $request->validated();

        $team->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Team updated successfully.',
            'data'    => $team
        ]);
    }

    public function delete($id)
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $team->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Team deleted successfully.'
        ]);
    }
}
