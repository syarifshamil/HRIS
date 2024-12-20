<?php

namespace App\Http\Controllers;

use App\Exports\HakAksesExport;
use App\Models\User;
use App\Models\Perusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SettingController extends Controller
{
    public function hak_akses(Request $request){
        $ha = User::all();
        if ($request->ajax()) {
            return DataTables::of($ha)
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/setting/hak-akses/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                    $btn .= '<a href="/setting/hak-akses/' . $row->id . '/edit" class="btn btn-danger btn-sm"><i class="fe fe-edit"></i></a>';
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

    public function akses_excel(){
        $akses = User::orderBy('role','asc')->get();
        $filename = 'Hak Akses.xlsx';
        return Excel::download(new HakAksesExport($akses), $filename);
    }

    public function export_pdf(Request $request){
        $data['akses'] = User::orderBy('role','asc')->get();;
        $data['perusahaan'] = Perusahaan::first();

        $pdf = Pdf::loadView('set.akses-pdf', $data)
            ->setPaper('a4', 'potrait');
        return $pdf->stream('Hak Akses.pdf');
    }

    public function perusahaan(){
        $data['perusahaan'] = Perusahaan::first();
        return view('set.perusahaan', $data);
    }

    public function formPerusahaan(){
        $data['perusahaan'] = Perusahaan::first();
        return view('set.form-perusahaan', $data);
    }
    public function storePerusahaan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:perusahaan,email',
            'telepon' => 'nullable',
            'website' => 'nullable|url',
            'alamat' => 'required',
            'logo' => 'nullable|image',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logo', 'public');
        }

        Perusahaan::create($validated);

        return redirect(route('perusahaan.index'))->with('message', 'Data perusahaan berhasil disimpan.');
    }

    public function updatePerusahaan(Request $request, $id)
    {
        $perusahaan = Perusahaan::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:perusahaan,email,' . $perusahaan->id,
            'telepon' => 'nullable',
            'website' => 'nullable|url',
            'logo' => 'nullable|image',
            'alamat' => 'nullable',
        ]);

        if ($request->hasFile('logo')) {
            if ($perusahaan->logo) {
                Storage::disk('public')->delete($perusahaan->logo);
            }
    
            $validated['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $perusahaan->update($validated);
    
        return redirect(route('perusahaan.index'))->with('message', 'Data perusahaan berhasil diperbarui.');
    }
}
