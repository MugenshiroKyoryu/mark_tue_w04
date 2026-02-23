@extends('../layouts.app')


@section('tag','ebd-w0')


@section('header')
    <h1 class="text-center text-6xl text-red-600">Tag</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>คำอธิบายแท็ก</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tags as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->tag_name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
