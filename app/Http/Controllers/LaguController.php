<?php

namespace App\Http\Controllers;

use App\Models\Lagu;
use Illuminate\Http\Request;

class LaguController extends Controller
{
    public function index()
    {
        $lagu = Lagu::all();
        return view('lagu.index', compact('lagu'));
    }

    public function create()
    {
        return view('lagu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_lagu' => 'required',
            'penyanyi' => 'required',
            'genre' => 'required'
        ]);

        Lagu::create($request->all());

        return redirect('/lagu');
    }

    public function edit($id)
    {
        $lagu = Lagu::findOrFail($id);
        return view('lagu.edit', compact('lagu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_lagu' => 'required',
            'penyanyi' => 'required',
            'genre' => 'required'
        ]);

        $lagu = Lagu::findOrFail($id);
        $lagu->update($request->all());

        return redirect('/lagu');
    }

    public function destroy($id)
    {
        $lagu = Lagu::findOrFail($id);
        $lagu->delete();

        return redirect('/lagu');
    }
}