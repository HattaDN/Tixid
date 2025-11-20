{{-- memanggil file template --}}
@extends('templates.app')

{{-- mengisi yield --}}
@section('content')
    @if (Session::get('success'))
        {{-- Auth::user() : mengambil data user yang login --}}
        {{-- format : Auth::user()->column_di_fillable --}}
        <div class="alert alert-success w-100">
            {{ Session::get('success') }} <b>Selamat Datang!, {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">
            {{ Session::get('logout') }}
        </div>
    @endif
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle w-100 d-flex align-items-center" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot me-2"></i> Bogor
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
        </ul>
    </div>
    {{-- carousel --}}
    <div id="carouselExampleIndicators" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselExampleIndicators" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://asset.tix.id/microsite_v2/95c6d895-2b35-4663-8fc9-8ef1589b9e26.webp"
                    class="d-block w-100" style="height: 450px" alt="Fnaf" />
            </div>
            <div class="carousel-item">
                <img src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/c9a27e0a-52f7-4cec-a932-b6246308a58e/dezk5hf-009131f3-a621-4f61-8f19-34210a5cb856.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiJcL2ZcL2M5YTI3ZTBhLTUyZj"
                    class="d-block w-100" style="height: 450px" alt="Spiderman" />
            </div>
            <div class="carousel-item">
                <img src="https://www.peacocktv.com/dam/growth/assets/Originals/twistedmetal/s2/twisted-metal-s2-trailer-thumbnail.jpg"
                    class="d-block w-100" style="height: 450px" alt="TwistedMetal" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleIndicators"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="d-flex justify-content-between container mt-4">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="mt-2">Sedang Tayang</h5>
        </div>
        <div>
            <a href="{{ route('home.movies') }}" class="btn btn-warning rounded-pill">Semua <i class="fa-solid fa-angle-right"></i></a>
        </div>
    </div>

    <div class="d-flex gap-2 container">
        <button type="button" class="btn btn-outline-primary  btn-rounded" data-mdb-ripple-init
            data-mdb-ripple-color="dark">Semua Film</button>
        <button type="button" class="btn btn-outline-secondary btn-rounded" data-mdb-ripple-init
            data-mdb-ripple-color="dark">XXI</button>
        <button type="button" class="btn btn-outline-secondary btn-rounded" data-mdb-ripple-init
            data-mdb-ripple-color="dark">CGI</button>
        <button type="button" class="btn btn-outline-secondary btn-rounded" data-mdb-ripple-init
            data-mdb-ripple-color="dark">Cinepolis</button>
        <button type="button" class="btn btn-outline-secondary btn-rounded" data-mdb-ripple-init
            data-mdb-ripple-color="dark">Imax</button>
    </div>
    {{-- card film --}}
    <div class="mt-3 d-flex justify-content-center flex-wrap container gap-3">
        @foreach ($movies as $movie)
            <div class="card shadow-sm" style="width: 15rem;">
                <img src="{{ asset('storage/' . $movie['poster']) }}" class="card-img-top" alt="{{ $movie['title'] }}"
                    style="height: 300px; object-fit: cover;" />

                <div class="card-body text-center p-2" style="padding: 0 !important">
                    <p class="card-text text-center bg-primary py-2"><a href="{{ route('schedule.detail', $movie['id']) }}"
                            class="text-warning"><b>BeliTiket</b></a></p>
                </div>
            </div>
        @endforeach
    </div>
    <footer class="bg-body-tertiary text-center text-lg-start mt-4">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2020 Copyright:
            <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
        </div>
        <!-- Copyright -->
    </footer>
@endsection
