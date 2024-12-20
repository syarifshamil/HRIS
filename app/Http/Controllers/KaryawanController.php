<?php

namespace App\Http\Controllers;

use App\Exports\KaryawanExport;
use App\Models\User;
use App\Models\DataPribadi;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $karyawan = User::with('datapribadi')
            ->where('status', 1)
            ->whereNot('role', 'Pelamar')
            ->whereIn('keterangan', ['Kontrak', 'Tetap']);
        if ($request->ajax()) {
            return DataTables::of($karyawan->get())
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/karyawan/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                    $btn .= '<a href="/karyawan/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('karyawan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karyawan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'keterangan' => 'required',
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

        return redirect(route('karyawan.index'))->with('message', 'Data karyawan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['karyawan'] = User::findOrFail($id);
        return view('karyawan.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['karyawan'] = User::findOrFail($id);
        return view('karyawan.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
            'keterangan' => 'required',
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

        return redirect(route('karyawan.index'))->with('message', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $karyawan = User::findOrFind($id);
        return $karyawan->delete();
    }

    public function export_excel(){
        $karyawan = User::with('datapribadi')
            ->where('status', 1)
            ->whereNot('role', 'Pelamar')
            ->whereIn('keterangan', ['Kontrak', 'Tetap'])
            ->orderBy('role','asc')->get();
        $filename = 'Karyawan.xlsx';
        return Excel::download(new KaryawanExport($karyawan), $filename);
    }
}
