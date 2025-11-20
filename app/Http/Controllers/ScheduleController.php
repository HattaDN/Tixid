<?php

// hanifffffff

namespace App\Http\Controllers;

// hsnifffff
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : mengambil fungsi relasi dari model,untuk mengakses detail relasi tidak hanya primary saja
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karena hours array
            'hours.*' => 'required',
        ], [
            'cinema_id.required' => 'bioskop harus dipilih',
            'movie_id.required' => 'film harus dipilih',
            'price.required' => 'harga harus diisi',
            'price.numeric' => 'harga harus diisi dengan angka',
            'hours.*.required' => 'jam harus diisi minimal satu data jam',
        ]);

        // ambil data jika sudah ada berdasarkan bioskop dan film yang sama
        $schedule = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->first();
        // jika ada data yg bioskop & film nya sama
        if ($schedule) {
            $hours = $schedule['hours'];
        } else {
            $hours = [];
        }
        $mergeHours = array_merge($hours, $request->hours);
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'gagal coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();

        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan format jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();

        return redirect()->route('staff.schedules.index')->with('success', 'berhasil menghapus data!');
    }

    public function trash()
    {
        // ORM yang digunakan terkait softdelete
        // onlyTrashed() -> filter data yang sudah dihapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal pada delete_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();

        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();

        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    //datatables
    public function datatables()
    {
        $schedules = Schedule::with(['cinema' , 'movie'])->get();
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinema', function ($schedules) {
            return $schedules->cinema ? $schedules->cinema->name : '-';
        })
        ->addColumn('movie', function($schedules) {
            return $schedules->movie ? $schedules->movie->title : '-';
        })
        ->addColumn('price', function($schedules){
            return 'Rp ' . number_format($schedules->price, 0, ',', '.');
        })
        ->addColumn('hours', function ($schedules){
            if (!$schedules->hours) return '-';
            $hours = is_array($schedules->hours) ? $schedules->hours : explode (',' , $schedules->hours);
            $html = '<ul>';
            foreach ($hours as $hours) {
                $html .= "<li>{$hours}</li>";
            }
            $html .= '</ul>';
            return $html;
        })
        ->addColumn('action', function ($schedules) {
            $btnEdit = '<a href="' . route('staff.schedules.edit', $schedules->id) . '" class="btn btn-primary me-1">Edit</a>';
            $btnDelete = '<form action="' . route('staff.schedules.delete', $schedules->id) . '" method="POST" style="display:inline-block">'
                . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger me-1">Hapus</button>
            </form>';
            return '<div class="d-flex justify-content-center align-items-center flex-wrap">'
                . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['hours', 'action'])
        ->make(true);
    }
}
