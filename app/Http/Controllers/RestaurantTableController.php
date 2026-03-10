<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::latest()->get();
        return view('tables.index', compact('tables'));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required',
            'capacity' => 'required|numeric',
            'status' => 'required'
        ]);

        RestaurantTable::create($request->all());

        return redirect()->route('tables.index')
            ->with('success','Table Added Successfully');
    }

    public function edit(RestaurantTable $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(Request $request, RestaurantTable $table)
    {
        $request->validate([
            'table_number'=>'required',
            'capacity'=>'required|numeric',
            'status'=>'required'
        ]);

        $table->update($request->all());

        return redirect()->route('tables.index')
            ->with('success','Table Updated Successfully');
    }

    public function destroy(RestaurantTable $table)
    {
        $table->delete();

        return redirect()->route('tables.index')
            ->with('success','Table Deleted Successfully');
    }
}
