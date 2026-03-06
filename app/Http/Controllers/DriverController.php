<?php

namespace App\Http\Controllers;

use App\Models\driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $driver = driver::all();
        return response()->json(['data' => $driver]); 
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
            return response()->json(['message' => 'forbidden'],403 );
        }

        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|string|unique:drivers,driver_id',
            'name' => 'required|string',
            'age' => 'required|integer|min:18',
            'gender' => ['required',Rule::in(['male','female'])],
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string'
        ]);
        if ($validator->fails()){
            return response()->json(['message' => 'invalid field'],422);
        }
        
        $driver = driver::create($validator->validated());
        return response()->json(['message' => 'create driver success', 'data' => $driver],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(driver $driver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(driver $driver)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, driver $driver, $driver_id)
    {

        $driver = driver::find($driver_id);
        if (!$driver){
            return response()->json(['message' => 'driver not found'], 404);
        }
        if (!$request->bearerToken()){
            return response()->json(['message' => 'forbidden'],403 );
        }

        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|string|unique:drivers,driver_id',
            'name' => 'required|string',
            'age' => 'required|integer|min:18',
            'gender' => ['required',Rule::in(['male','female'])],
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string'
        ]);

        if ($validator->fails()){
            return response()->json(['message' => 'invalid field'],422);
        }

        $driver -> update($validator->validated());

        return response()->json(['message' => 'updrate driver success', 'data' => $driver],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, driver $driver, $driver_id)
    {
        $driver = driver::find($driver_id);
        if (!$request->bearerToken()){
            return response()->json(['message' => 'forbidden']);
        }

        $driver->delete();
        return response()->json(['message' => 'delete driver success']);
    }
}
