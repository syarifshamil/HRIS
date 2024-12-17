<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SettingController extends Controller
{
    public function hak_akses(Request $request){
        $ha = User::all();
        if ($request->ajax()) {
            return DataTables::of($ha)
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/setting/hak-akses/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                    $btn .= '<a href="/setting/hak-akses/' . $row->id . '/edit" class="btn btn-danger btn-sm"><i class="bi bi-pencil"></i></a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('set.hak-akses');
    }

    public function edit_akses($id){
        $data['user'] = User::findOrFail($id);
        return view('set.edit-hak-akses', $data);
    }

    public function update_akses(Request $request, $id){
        $request->validate([
            'role' => 'required',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->all());
        $user->syncRoles([$request->role]);

        return redirect(route('akses.index'))->with('message','Hak akses user berhasil diperbarui.');
    }

    public function show_akses($id){
        $data['user'] = User::findOrFail($id);
        return view('set.show-akses', $data);
    }
}
