<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SkinRequest;
use App\Models\Skin;

class SkinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Skin::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SkinRequest $request)
    {
        $this->authorize('create', Skin::class);
         $skin = Skin::create($request->validated());
         return response()->json($skin, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SkinRequest $request, string $id)
    {
        $skin = Skin::findOrFail($id);
        $skin->update($request->validated());
        return response()->json($skin,);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $skin = Skin::findOrFail($id);
        $skin->delete();
        return response()->json(null, 204);
    }
}
