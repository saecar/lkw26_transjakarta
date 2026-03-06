<?php

namespace App\Http\Controllers;

use App\Models\bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bus = bus::all();
        return response()->json(['data' => $bus]);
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
        if  (!$request->bearerToken()){
            return response()->json(['message' => 'forbidden'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'plate_number' => 'required|string',
            'brand' => 'required|string',
            'type' => ['required',Rule::in(['small','big','articulated'])],
            'fuel' => ['required',Rule::in(['diesel','petrol','gas','electric'])],
        ]);
        if ($validator->fails()){
            return response()->json(['message' => 'invalid field'],422);
        }
        
        $bus = bus::create($validator->validated());
        return response()->json(['message'=>'create bus success', 'data' => $bus],200);

       
        

    }

    /**
     * Display the specified resource.
     */
    public function show(bus $bus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(bus $bus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, bus $bus, $id)
    {
        $bus = bus::find($id);
        if(!$bus) {
            return response()->json(['message' => 'bus not found'], 404);
        }
        $validator = Validator::make($request->all(), [
            'plate_number' => 'required',
            'brand' => 'required',
            'type' => ['required',Rule::in(['small','big','articulated'])],
            'fuel' => ['required',Rule::in(['diesel','petrol','gas','electric'])],
        ]);

        
        if ($validator ->fails()){
            return response()->json(['message' => 'invalid field'],422);
        }
        $bus -> update($validator->validated());
        if (!$request->bearerToken()){
            return response()->json(['message' => 'forbidden'], 403);
        }

        return response()->json(['message' => 'update bus success', 'data' => $bus ],200 );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(bus $bus, $id)
    {
        $bus = bus::find($id);
        if (!$bus) {
            return response()->json(['message' => 'bus not found'], 404);
        }

        $bus -> delete();
        return response()->json(['message' => 'delete bus success'], 200);
    }
}
