@extends('templates.app')

@section('content')
    <div class="container mt-5">
        {{-- Pesan sukses atau gagal --}}
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif

        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <h5 class="mt-3">Data Film</h5>

        <table class="table table-bordered align-middle" id="moviesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Poster</th>
                    <th>Judul Film</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>

        <!-- Modal Detail -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    function showModal(item) {
        let image = "{{ asset('storage') }}/" + item.poster;
        let content = `
            <div class="text-center mb-3">
                <img src="${image}" width="200" class="rounded shadow">
            </div>
            <ul class="list-group text-start">
                <li class="list-group-item"><strong>Judul:</strong> ${item.title}</li>
                <li class="list-group-item"><strong>Durasi:</strong> ${item.duration} menit</li>
                <li class="list-group-item"><strong>Genre:</strong> ${item.genre}</li>
                <li class="list-group-item"><strong>Sutradara:</strong> ${item.director}</li>
                <li class="list-group-item"><strong>Usia Minimal:</strong> <span class="badge bg-danger">${item.age_rating}+</span></li>
                <li class="list-group-item"><strong>Sinopsis:</strong> ${item.description}</li>
            </ul>
        `;

        document.querySelector("#modalDetailBody").innerHTML = content;
        new bootstrap.Modal(document.querySelector("#modalDetail")).show();
    };

    $(function(){
            $('#moviesTable').DataTable({
                processing: true,
                //data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                //routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.movies.datatables') }}",
                //urutan column (td), pastikan urutan sesuai th
                //data: 'nama' -> nama diambil dari rawColumn jika addColumn, atau field dari model fillable
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'poster_img', name: 'poster_img', orderable: false, searchable: false},
                    { data: 'title', name: 'title', orderable: false, searchable: false},
                    { data: 'actived_badge', name: 'actived_badge', orderable: false, searchable: false},
                    { data: 'action', name: 'action'},
                ]
            });
        });
</script>
@endpush
