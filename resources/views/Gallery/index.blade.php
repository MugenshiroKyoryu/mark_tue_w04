@extends('../layouts.app')

@section('Gallery','ebd-w0')

@section('header')
    <h1 class="text-center text-6xl text-red-600">Gallery</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table table-auto w-full">
                <thead class="text-left">
                    <tr>
                        <th class="w-20">ID</th>
                        <th class="w-64">คำอธิบายแท็ก</th>
                    </tr>
                </thead>
                <tbody class="text-left">
                    @foreach ($Gallery as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
