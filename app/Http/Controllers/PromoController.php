<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('created_at', 'desc')->get();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'promo_code' => 'required',
            'tipe_promo' => 'required',
            'discount' => 'required',
        ], [
            'promo_code.required' => 'Promo Harus diisi',
            'tipe_promo.required' => 'Promo Harus diisi',
            'discount.required'=>'Diskon Harus diisi',
        ]);

        // Map input dari form ke kolom di database
        Promo::create([
            'promo_code' => $validated['promo'],
            'type' => $validated['tipe_promo'],
            'discount' => $validated['diskon'],
            'active' => 1,
        ]);

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dibuat.');
    }





    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'promo_code' => 'required', // fix: sebelumnya salah 'promo_code'
            'tipe_promo' => 'required',
            'discount' => 'required',
        ], [
            'promo_code.required' => 'Promo Harus diisi',
            'tipe_promo.required' => 'Promo Harus diisi',
            'discount.required'=>'Diskon Harus diisi',
        ]);
        $updateData=Promo::where('id',$id)->update([
        'promo_code'=>$request->promo,
        'type'=>$request->tipe_promo,
        'discount'=>$request->diskon,

    ]);
    if($updateData){
        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diperbarui.');
    }else{
        return redirect()->back()-with('failed','Gagal! silahkan coba lagi');
    }
}



    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->active = $promo->active == 1 ? 0 : 1;
        $promo->save();

        return redirect()->route('staff.promos.index')->with('success', 'Status film berhasil diubah!');
    }

    public function export()
    {
        $fileName = 'data-promo.xlsx';
        return Excel::download(new PromoExport, $fileName);
    }

    //datatables
    public function datatables()
    {
        $promos = Promo::query();
        return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('discount', function($promo){
            if ($promo['type'] == 'rupiah') {
                return '<span>Rp. ' . number_format($promo['discount'], 0, ',', ',') . '</span>';
            } else {
                return '<span>' . $promo['discount'] . ' %</span>';
            }
        })
        ->addColumn('type', function($promo){
            $type = $promo->type;
            return '<td>' . $type . '</td>';
        })
        ->addColumn('active', function($promo){
            if($promo->active){
                return '<span class="badge badge-success">Aktif</span>';
            } else{
                return '<span class="badge badge-danger">Non-Aktif</span>';
            }
        })

        ->addColumn('action', function($promo){
            $btnEdit =  '<a href="' . route('staff.promos.edit', $promo->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = ' <form action="' . route('staff.promos.delete', $promo->id) . '" method="POST" style="display: inline-block;">
                            ' . csrf_field() . method_field('DELETE') .'
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';

            $btnNonAktif = '';
            if($promo->active ){
                $btnNonAktif = ' <form action="' . route('staff.promos.toggleActive', $promo->id) . '"  method="POST" style="display: inline-block;">
                            ' . csrf_field() . method_field('PUT') .'
                            <button type="submit" class="btn btn-warning me-2">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['discount', 'type', 'active' , 'action'])
        ->make(true);
    }
}
