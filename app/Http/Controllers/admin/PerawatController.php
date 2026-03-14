<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Perawat;
use App\Models\User;

class PerawatController extends Controller
{
    public function index()
    {
        $data = Perawat::with('user')->orderBy('id_perawat','ASC')->get();
        return view('admin.perawat.index', compact('data'));
    }

    public function create()
    {
        $users = User::whereHas('roles', function($q){
            $q->where('role.idrole', 3);
        })->get();

        return view('admin.perawat.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'iduser'        => 'required|exists:user,iduser',
            'alamat'        => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:45',
            'jenis_kelamin' => 'required|in:L,P',
            'pendidikan'    => 'nullable|string|max:255',
        ]);

        Perawat::create($request->only(['iduser', 'alamat', 'no_hp', 'jenis_kelamin', 'pendidikan']));

        return redirect()->route('admin.perawat.index')
            ->with('success', 'Data perawat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = Perawat::findOrFail($id);
        $users = User::whereHas('roles', function($q){
            $q->where('role.idrole', 3);
        })->get();


        return view('admin.perawat.edit', compact('data','users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'iduser'        => 'required|exists:user,iduser',
            'alamat'        => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:45',
            'jenis_kelamin' => 'required|in:L,P',
            'pendidikan'    => 'nullable|string|max:255',
        ]);

        $data = Perawat::findOrFail($id);
        $data->update($request->only(['iduser', 'alamat', 'no_hp', 'jenis_kelamin', 'pendidikan']));

        return redirect()->route('admin.perawat.index')
            ->with('success', 'Data perawat berhasil diperbarui!');
    }


    public function destroy($id)
    {
        $data = Perawat::findOrFail($id);
        $data->deleted_by = auth()->id(); 
        $data->save();

        $data->delete(); 

        return redirect()->route('admin.perawat.index')
            ->with('success', 'Data perawat berhasil dihapus!');
    }
}
