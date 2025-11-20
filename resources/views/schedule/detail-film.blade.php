@extends('templates.app')


{{-- mengisi yield --}}
@section('content')
    <div class="pt-5">
        <div class="w-75 d-flex  m-auto">
            {{-- poster + detail film --}}
            <div class="mx-5" style="width: 150px; height: 200px;">
                <img src="{{ asset('storage/' . $movie['poster']) }}" alt="{{ $movie['title'] }}" class="w-100 mx-5 rounded">
            </div>
            <div class="ms-5 mt-4">
                <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><b class="text-secondary">Gendre</b></td>
                        <td class="ps-3">{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Durasi</b></td>
                        <td class="ps-3">{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="ps-3">{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Rating Usia</b></td>
                        <td class="ps-3"><span class="badge bg-danger">{{ $movie['age_rating'] }}+</span></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4 flex-column align-items-center w-100">
            @php
                //request()->get('pricce') : mengambil request, mengambil href="?"
                if (request()->get('price')) {
                    //digunakan untuk mengaktifkan tab jadwal jika ada sortir/request price
                    $activeTab = true;
                    //kalau sudah sortir price dan type nya asc ubah jadi desc
                    if (request()->get('price') == 'ASC') {
                        $typePrice = 'DESC';
                    } else {
                        //kalau sebelumnya bukan ASC (berarti DESC), type sortir jadi ASC
                        $typePrice = 'ASC';
                    }
                } else {
                    $activeTab = false;
                    //kalau belum pernah sortir (belum ada ?price) berarti typenya ASC
                    $typePrice = 'ASC';
                }
            @endphp
            {{-- tab sinopsis + jadwal --}}
            <ul class="nav nav-underline">
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == false ? 'show active' : '' }}" aria-current="page"
                        data-bs-toggle="tab" data-bs-target="#sinopsis-tab-pane">Sinopsis</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == true ? 'show active' : '' }}" data-bs-toggle="tab"
                        data-bs-target="#jadwal-tab-pane">Jadwal</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                {{-- kalau $activeTab nya false munculin tab sinopsis --}}
                <div class="tab-pane fade {{ $activeTab == false ? 'show active' : '' }}" id="sinopsis-tab-pane"
                    role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                    <div class="mt-3 w-100 d-block mx-auto" style="text-align: justify">
                        {{ $movie['description'] }}
                    </div>
                </div>
                {{-- kalau $activeTab nya true munculin tab jadwal --}}
                <div class="tab-pane fade {{ $activeTab == true ? 'show active' : '' }}" id="jadwal-tab-pane"
                    role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                    <div class="dropdown w-100 mt-3">
                        <button class="btn btn-secondary dropdown-toggle w-100" type="button" id="dropdownMenuButton"
                            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            Sortir
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                            {{-- ? di href untuk mengirim data ke route GET. mengirim data price dengan isi ASC ke route ini --}}
                            <li><a class="dropdown-item" href="?price={{ $typePrice }}">Harga</a></li>
                            <li><a class="dropdown-item" href="#">Alfabet</a></li>
                        </ul>
                    </div>
                    <div class="w-100 d-flex flex-column">
                        @foreach ($movie['schedules'] as $schedule)
                            <div class="d-flex justify-content-between my-3">
                                <div><i class="fa-solid fa-building"></i> <b>{{ $schedule['cinema']['name'] }}</b>
                                </div>
                                <div> Rp. {{ number_format($schedule['price'], 0, ',', ',') }}</div>
                            </div>
                            <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                            <br>
                            <div class="d-flex flex-wrap">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    <button class="btn btn-outline-secondary me-2" onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)"> {{ $hours }} </button>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-100 fixed-button bg-light text-center py-3 mt-2" id="wrapBtn">
        {{-- javascript:void(0) : menonaktifkan href --}}
        <a href="javascript:void(0)" id="btnTiket">BELI TIKET</a>
    </div>
@endsection

@push('script')
    <script>
        let btnBefore = null;
        function selectedHour(scheduleId, hourId, element){
            // ada btnBefore (sebelumnya pernah klik btn lain)
            if (btnBefore) {
                //ubah warna btn yang klik sblumnya ke abuabu lagi
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '';
            }
            //warna biru ke btn yang baru di klik
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '#112646';
            //update btnBefore ke element baru
            btnBefore = element;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTiket = document.querySelector("#btnTiket");
            //warna bitu di tulisan beli TIKET
            wrapBtn.style.background = '#112646';
            //hapus class bg-light
            wrapBtn.classList.remove('bg-light');
            //teks di href warna putih
            btnTiket.style.color = 'white';

            // mengarahkan ke route web.php
            let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}".replace(":scheduleId", scheduleId).replace(":hourId", hourId);
            //replace -> mengganti ":" menjadi data asli dari variable js (parameter fungsi). mengisi path dinamis web.php
            //simpan url di href
            btnTiket.href = url;
        }
    </script>
@endpush
