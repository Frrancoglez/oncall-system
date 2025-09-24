<?php

namespace App\Http\Controllers;

use App\Http\Requests\OncallType\StoreTypesRequest;
use App\Http\Requests\OncallType\UpdateTypesRequest;
use App\Models\OncallType;
use Illuminate\Http\Request;

class OncallTypeController extends Controller
{
    public function index()
    {
        $types = OncallType::all();

        if ($types->isEmpty()) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No records found.'
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall types founds successfully.',
            'data'    => $types
        ]);
    }

    public function show($id)
    {
        $type = OncallType::find($id);

        if (!$type) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.'
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall type found successfully.',
            'data'    => $type
        ]);        
    }

    public function create(StoreTypesRequest $request)
    {
        $validate = $request->validated();

        $type = OncallType::create([
            'description' => $validate['description'],
            'value'       => $validate['value']
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall type created successfully.',
            'data'    => $type
        ], 201);
    }

    public function update(UpdateTypesRequest $request, $id)
    {
        $type = OncallType::find($id);

        if(!$type)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Record not found.',
                'data'    => []
            ],404);
        }

        $validate = $request->validated();

        $type->update($validate);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall Type updated successfully.',
            'data'    => $type
        ]);
    }

    public function delete($id)
    {
        $type = OncallType::find($id);

        if (!$type) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'No record found.'
            ], 404);
        }

        $type->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Oncall type deleted successfully.',
        ]); 
    }
}
