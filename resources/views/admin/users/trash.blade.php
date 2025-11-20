@extends('templates.app')

@section('content')

            <table class="table my-3 table-bordered">
            <tr>
                <th></th>
                <th class="text-center">Nama</th>
                <th class="text-center">Email</th>
                <th class="text-center">User</th>
                <th class="text-center">Aksi</th>
            </tr>
            @foreach ($users as $key => $user)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-info">Edit</a>
                        <form action="{{ route('admin.users.delete', $user->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
@endsection
