@extends('templates.app')

@section('content')
    <div class="card w-50 mt-4 d-block mx-auto p-4">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('tickets.export_pdf', $ticket['id']) }}" class="btn btn-secondary">Unduh (.pdf)</a>
        </div>
        <div class="card-body d-flex justify-content-center flex-wrap">
            {{-- looping struk tiket sesuai jumlah kursi --}}
            @foreach ($ticket['rows_of_seats'] as $kursi)
                <div class="me-3">
                    <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                    <hr>
                    <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                    <p>Tanggal : {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:i') }}</p>
                    <p>Kursi : {{ $kursi }}</p>
                    <p>Harga Tiket : Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
