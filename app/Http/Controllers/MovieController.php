<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all(); // ambil semua data

        return view('admin.movie.index', compact('movies'));
    }

    public function chartData()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        // karna chart hanya perlu jumlah, jadi hitung dengan count()
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Show movie list for home page (only active movies).
     */
    public function home()
    {
        // where ('field', 'value') : mengambil data dengan kondisi tertentu
        // orderBy('field', 'ASC/DESC') : mengurutkan data berdasarkan field
        // get() : mengambil data
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();

        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request)
    {
        $title = $request->search_movie;
        if($title !="") {
            $movies = Movie::where('title', 'like', '%'.$title.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }


        return view('home_movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        //
        $priceSort = $request->price;
        if ($priceSort) {
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($priceSort) {
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }
        return view('schedule.detail-film', compact('movie'));
        // ambil data film beserta schedule dan bioskop pada schedule
        // 'schedules.cinema' -> karna relasi cinemanya ada di model Schedule bukan movie
        // first() -> ambil satu data saja
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required|mimes:jpg,jpeg,png,webp,svg',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus berupa angka',
            'poster.required' => 'Poster film harus diisi',
            'poster.mimes' => 'Poster harus JPG, JPEG, PNG, WEBP, atau SVG',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis minimal 10 karakter',
        ]);

        // upload poster
        $gambar = $request->file('poster');
        $namaGambar = Str::random(5).'-poster.'.$gambar->getClientOriginalExtension();
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        // simpan data
        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1,
        ]);

        return $createData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat data film!')
            : redirect()->back()->with('error', 'Gagal, silakan coba lagi!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return view('admin.movie.show', compact('movie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);

        if (! $movie) {
            return redirect()->route('admin.movies.index')->with('failed', 'Film tidak ditemukan');
        }

        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'mimes:jpg,jpeg,png,webp,svg',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus berupa angka',
            'poster.mimes' => 'Poster harus JPG, JPEG, PNG, WEBP, atau SVG',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis minimal 10 karakter',
        ]);

        $movie = Movie::find($id);

        if (! $movie) {
            return redirect()->route('admin.movies.index')->with('failed', 'Film tidak ditemukan');
        }

        // jika ada poster baru, hapus file lama
        if ($request->file('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }

            $gambar = $request->file('poster');
            $namaGambar = Str::random(5).'-poster.'.$gambar->getClientOriginalExtension();
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path ?? $movie->poster,
            'description' => $request->description,
            'actived' => 1,
        ]);

        return $updateData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah data film!')
            : redirect()->back()->with('error', 'Gagal, silakan coba lagi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $movie = Movie::find($id);
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('failed', 'tidak dapat menghapus data bioskop! data tertaut dengan jadwal tayang');
        }

        if (! $movie) {
            return redirect()->back()->with('failed', 'Film tidak ditemukan');
        }

        // hapus data film
        return $movie->delete()
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data film')
            : redirect()->back()->with('failed', 'Data film gagal dihapus');
    }


    public function trash()
    {
        // ORM yang digunakan terkait softdelete
        // onlyTrashed() -> filter data yang sudah dihapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal pada delete_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya
        $movieTrash = Movie::onlyTrashed()->get();

        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        // hapus poster kalau ada
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }
        $movie->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function toggleStatus($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update([
            'actived' => 0,
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Film dinonaktifkan');
    }

    // export
    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-film.xlsx';

        // proses Unduh
        return Excel::download(new CinemaExport, $fileName);
    }

    //datatables
    public function datatables()
    {
        $movies = Movie::query();
        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster_img', function ($movie){
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70">';
        })
        ->addColumn('actived_badge', function($movie){
            if($movie->actived){
                return '<span class="badge bg-success">Aktif</span>';
            } else{
                return '<span class="badge bg-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function($movie){
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' . json_encode($movie) . ')\'>Detail</button>';
            $btnEdit =  '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = ' <form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display: inline-block;">
                            ' . csrf_field() . method_field('DELETE') .'
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if($movie->actived){
                $btnNonAktif = ' <form action="' . route('admin.movies.toggleStatus', $movie->id) . '"  method="POST" style="display: inline-block;">
                            ' . csrf_field() . method_field('PUT') .'
                            <button type="submit" class="btn btn-warning me-2">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['poster_img', 'actived_badge', 'action'])
        ->make(true);
    }
}
