<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Libro::query();
        if($s = $request->query('search')){
            $query->where(function($w) use ($s){
                $w->where('titulo', 'like', "%$s%")
                  ->orWhere('autor', 'like', "%$s%")
                  ->orWhere('categoria', 'like', "%$s%");
            });
        }
        return $query->latest('libro_id')->paginate(5);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
