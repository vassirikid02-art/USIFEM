<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Femme;
use App\Models\Usine;

class FemmeController extends Controller
{
    /**  
     * Display a listing of the resource.
     */
    public function index()
    {
  
        $femmes = Femme::all();
        return view('femme.index', compact('femmes'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() 
    {      
        $usines = Usine::all();
       return view ('femme/create', compact('usines')); // 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //dd($request->except(['_token']));

        $request->validate([
            'nom' => 'required|string|max:50',
            'prenoms' => 'required|string|max:50',
            'usine_id' => 'required|integer',
            'date_naissance' => 'nullable|string|min:10|max:50',
            'contact' => 'nullable|string|max:50',
            'fonction' => 'nullable|string|max:50',
            'situation_matrimoniale' => 'nullable|string|max:50',
        ]);

        //Femme::create($request->all());
        Femme::create($request->except(['_token']));

        return redirect()->route('femmes.index')
                         ->with('success', 'Bénéficiaire ajoutée avec succès ✅');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       
        $femme = Femme::findOrFail($id);
        return view('femmes.show', compact('femme'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
        $femme = Femme::findOrFail($id);
        return view('femmes.edit', compact('femme'));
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
        
        $femme = Femme::findOrFail($id);
        $femme->delete();
        return redirect()->route('femmes.index')->with('success', 'Femme supprimée avec succès.');
    
    }
}
