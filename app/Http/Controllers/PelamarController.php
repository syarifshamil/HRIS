<?php

namespace App\Http\Controllers;

use App\Exports\PelamarExport;
use App\Models\User;
use App\Models\DataPribadi;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class PelamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $karyawan = User::with('datapribadi')->where('role', 'Pelamar')->where('status', 1);
        if ($request->ajax()) {
            return DataTables::of($karyawan->get())
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/pelamar/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                    $btn .= '<a href="/pelamar/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('pelamar.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelamar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'telepon' => 'required',
            'nik' => 'required|unique:data_pribadi,nik',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'gender' => 'required',
            'alamat' => 'required',
        ]);

        $request['password'] = Hash::make($request->password);
        $user = User::create($request->all());
        $user->assignRole($request->role);

        $request['user_id'] = $user->id;
        DataPribadi::create($request->all());

        return redirect(route('pelamar.index'))->with('message', 'Data pelamar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['pelamar'] = User::findOrFail($id);
        return view('pelamar.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['pelamar'] = User::findOrFail($id);
        return view('pelamar.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $dataPribadi = DataPribadi::where('user_id', $user->id)->firstOrFail();
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
            'telepon' => 'required',
            'nik' => 'required|unique:data_pribadi,nik,' . $dataPribadi->id,
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'gender' => 'required',
            'alamat' => 'required',
        ]);

        $dataUser = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $dataUser['password'] = Hash::make($request->password);
        }

        $user->update($dataUser);
        if (method_exists($user, 'syncRoles')) {
            $user->syncRoles([$request->role]);
        }

        $dataPribadi->update($request->all());

        return redirect(route('pelamar.index'))->with('message', 'Data pelamar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelamar = User::findOrFind($id);
        return $pelamar->delete();
    }

    public function export_excel(){
        $pelamar = User::with('datapribadi')->where('role', 'Pelamar')->where('status', 1)
            ->orderBy('created_at','asc')->get();
        $filename = 'Pelamar.xlsx';
        return Excel::download(new PelamarExport($pelamar), $filename);
    }
}
