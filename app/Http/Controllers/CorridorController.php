<?php

namespace App\Http\Controllers;

use App\Http\Requests\CorridorRequest;
use App\Models\bus;
use App\Models\corridor;
use App\Models\driver;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CorridorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $corridor = corridor::all();
        return response()->json(['data' => $corridor]);

        if ($request->bearerToken()){
            return response()->json(['message' => 'forbidden']);
        }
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

        if (!$request->bearerToken()){
            return response()->json(['message' => 'fobidden'],403);
        }

        $validator = Validator::make($request->all(), [
            'corridor_code' => 'required|string',
            'driver_id' => 'required|string',
            'bus_id' => 'required|integer',
            'duly_date' => 'required|date',
            'start_time' => 'required|date_format:H:i', 
            'finish_time' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()){
            return response()->json(['message' => 'invalid field', 'errors' => $validator->errors()]);
        }
        $conflict = corridor::where('duly_date', $request->duly_date)->where(function ($q)use($request){
            $q->where('driver_id', $request->driver_id)->orWhere('bus_id', $request->bus_id);
        })->exists();
        if ($conflict){
            return response()->json(['message' => 'invalid field'],422);
        }

        $start = Carbon::parse($request->start_time);
        $finish = Carbon::parse($request->finish_time);
        $duration = $finish->diffInMinutes($start);
        $corridor = corridor::create([
            'corridor_code' => $request->corridor_code,
            'driver_id' => $request->driver_id,
            'bus_id' => $request->bus_id,
            'duly_date' => $request->duly_date,
            'start_time' => $request->start_time, 
            'finish_time' => $request->finish_time,
            'duly_time_in_minute' => $duration
        ]);


        return response()->json(['message'=> 'success','data' => $corridor], 200);

        
    }

    /**
     * Display the specified resource.
     */
    public function show(corridor $corridor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(corridor $corridor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( $request, corridor $corridor)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        if (!$request->bearerToken()){
            return response()->json(['message' => 'forbidden'],403);
        }
        $corridor = corridor::find($id);
        
        $corridor -> delete();
        return response()->json(['delete corridor success']);
    }
}
