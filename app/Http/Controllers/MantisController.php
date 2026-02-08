<?php

namespace App\Http\Controllers;

use App\Models\Mantis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MantisController extends Controller
{
    public function index()
    {
        $mantis = Mantis::get();
        return view('dashboard', compact('mantis'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'url' => 'required|string|max:255',
            'title' => 'required|string',
            'sprint' => 'required|string|max:255',
            'tipo' => ['required', Rule::in(['mejora de funcionalidad', 'bug fix', 'actividad'])],
        ]);

        Mantis::create($validatedData);

        return redirect()->route('dashboard')->with('success', 'Mantis created successfully!');
    }

    public function featuresIndex($id)
    {
        $mantis = Mantis::findOrFail($id);
        $mantis->load('features');
        $features = $mantis->features;
        return view('mantis-features', compact('mantis', 'features'));
    }

    public function addFeature(Request $request, Mantis $mantis)
    {
        $validatedData = $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $mantis->features()->create($validatedData);

        return redirect()->route('mantis.features', $mantis->id)->with('success', 'Feature added successfully!');
    }
}
