<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Person;

class PersonController extends Controller
{
    /**
     * Show the form to create a new person.
     */
    public function create()
    {
        return view('persons.create');
    }

    /**
     * Store a newly created person in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|unique:persons,email',
            'age' => 'nullable|integer|min:0',
            'sexe' => 'nullable|in:male,female,other',
        ]);

        $person = Person::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'person' => $person], 201);
        }

        return redirect()->back()->with('success', 'Personne ajoutée avec succès.');
    }
}
