<?php

namespace App\Http\Controllers;

use App\Http\Requests\Oncall\StoreOncallRequest;
use App\Http\Requests\Oncall\UpdateOncallRequest;
use App\Models\Oncall;
use Carbon\Carbon;

class OncallController extends Controller
{
    public function index()
    {
        $oncalls = Oncall::with(['oncall_type', 'engineer'])->get();

        if ($oncalls->isEmpty()) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncalls founds successfully.',
            'data'    => $oncalls
        ]);
    }

    public function show($id)
    {
        $oncall = Oncall::with(['oncall_type', 'engineer'])->find($id);

        if (!$oncall) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall found successfully.',
            'data'    => $oncall
        ]);
    }

    public function create(StoreOncallRequest $request)
    {
        $validate = $request->validated();

        $inputDate = Carbon::parse($request['date']);
        $nowDate = Carbon::now()->startOfDay();

        if($inputDate->lt($nowDate))
        {
            return response()->json([
                'status' => 'Error',
                'message' => 'The date cannot be earlier than the current one.'
            ]);
        }

        $oncall = Oncall::create([
            'date'        => $validate['date'],
            'id_type'     => $validate['id_type'],
            'id_engineer' => $validate['id_engineer']
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall created successfully.',
            'data'    => $oncall
        ], 201);
    }

    public function update(UpdateOncallRequest $request, $id)
    {
        $oncall = Oncall::find($id);

        if(!$oncall)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Record not found.',
                'data'    => []
            ], 404);
        }

        $validate = $request->validated();

        $oncall->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall updated successfully.',
            'data'    => $oncall
        ]);

    }

    public function delete($id)
    {
        $oncall = Oncall::find($id);

        if (!$oncall) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.',
                'data'    => []
            ], 404);
        }

        $oncall->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall deleted successfully.'
        ]);
    }
}
