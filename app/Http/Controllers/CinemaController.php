<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();

        return view('admin.cinema.index', compact('cinemas'));
        // compact -> argumen pada fungsi akakn sama dengan nama variabel yang akna dikirim ke blade
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama wajib diisi minimal 3 huruf',
            'location.required' => 'Lokasi bioskop harus diisi',
            'location.min' => 'Lokasi wajib diisi minimal 10 huruf',
        ]);

        // kirim data
        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        // redirect / perpindahan halaman
        if ($createCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal membuat data bioskop');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $cinema = Cinema::find($id);

        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama wajib diisi minimal 3 huruf',
            'location.required' => 'Lokasi bioskop harus diisi',
            'location.min' => 'Lokasi wajib diisi minimal 10 huruf',
        ]);

        // kirim data
        $updateCinema = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if ($updateCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data bioskop!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('failed', 'tidak dapat menghapus data bioskop! data tertaut dengan jadwal tayang');
        }

        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data bioskop!');
        }
    }

    public function trash()
    {
        // ORM yang digunakan terkait softdelete
        // onlyTrashed() -> filter data yang sudah dihapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal pada delete_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya
        $cinemaTrash = Cinema::onlyTrashed()->get();

        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = Movie::onlyTrashed()->find($id);
        $cinema->restore();

        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        // hapus poster kalau ada
        if ($cinema->poster && Storage::disk('public')->exists($cinema->poster)) {
            Storage::disk('public')->delete($cinema->poster);
        }
        $cinema->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function toggleStatus($id)
    {
        $cinema = Cinema::findOrFail($id);
        $cinema->update([
            'actived' => 0,
        ]);

        return redirect()->route('admin.cinemas.index')->with('success', 'Film dinonaktifkan');
    }

    // export
    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-film.xlsx';

        // proses Unduh
        return Excel::download(new CinemaExport, $fileName);
    }

    public function datatables()
    {
        $cinemas = Cinema::query();

        return DataTables::of($cinemas)
            ->addIndexColumn()
            ->addColumn('action', function ($cinemas) {
                $btDetail = '<button type="button" class="btn btn-secondary me-1"
            onclick=\'showModal('.json_encode($cinemas).')\'>Detail</button>';
                $btnEdit = '<a href="'.route('admin.cinemas.edit', $cinemas->id).'" class="btn btn-primary">Edit</a>';
                $btDelete = ' <form action="'.route('admin.cinemas.delete',
                    $cinemas->id).'" method="POST"  style="display:inline-block">
            '.csrf_field().method_field('DELETE').'
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';

                return '<div class="d-flex justify-content-center align-items-center
            gap-2">'.$btDetail.$btnEdit.$btDelete.'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);

    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namarelasi' , function($q) { ... })
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
