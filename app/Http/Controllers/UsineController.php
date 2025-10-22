<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Usine;
use App\Models\Region;
use App\Models\Statut;
use App\Models\Femme;

class UsineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Liste des usines
        $usines = Usine::all();
       // $usines = Usine::with('regions')->with('statuts')->all();
        $test = "tes";

        //dd($usines);

          // return view('listeusine');
            // return view('usines/menu');
            return view('listeusine', compact('usines', 'test'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $statuts = Statut::all();
        $regions = Region::all();

       // dd($regions);

        return view('usines.create', compact('statuts', 'regions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //dd($request);

        $validated = $request->validate([
            'nom' => 'required|max:50',
            'localite' => 'required|max:50',
            'situation' => 'string|max:50',
            'superficie' => 'string|max:50',
            'statut_id' => 'required|integer',
            'region_id' => 'required|integer',
            'description' => 'required',
        ]);

        $usine = new Usine();
        $usine->nom = $request->nom;
        $usine->localite = $request->localite;
        $usine->situation = $request->situation;
        $usine->superficie = $request->superficie;
        $usine->statut_id = $request->statut_id;
        $usine->region_id = $request->region_id;
        $usine->description = $request->description;

        $usine->save();

        //return redirect('usines');
        return redirect()->route('usines.index');


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $usine = Usine::find($id);
        $femmes = Femme::where('usine_id', '=', $id)->get();
        $user = '';

        return view('usines.show', compact('usine', 'femmes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $usine = Usine::find($id);
        $statuts = Statut::all();
        $regions = Region::all();

        return view('usines.edit', compact('usine', 'statuts', 'regions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $usine = Usine::find($id);
        
        $validated = $request->validate([
            'nom' => 'required|max:50',
            'localite' => 'required|max:50',
            'situation' => 'string|max:50',
            'superficie' => 'string|max:50',
            'statut_id' => 'required|integer',
            'region_id' => 'required|integer',
            'description' => 'required',
        ]);

        //$usine = new Usine();
        $usine->nom = $request->nom;
        $usine->localite = $request->localite;
        $usine->situation = $request->situation;
        $usine->superficie = $request->superficie;
        $usine->statut_id = $request->statut_id;
        $usine->region_id = $request->region_id;
        $usine->description = $request->description;

        $usine->save();

        //return redirect('usines');
        return redirect()->route('usines.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $usine = Usine::find($id);
        //dd($usine);

        //
        $usine->delete();
        
        return back();
        

    }


    
    
}

