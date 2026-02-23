@extends('../layouts.app')

@section('Communities','ebd-w0')

@section('header')
    <h1 class="text-center text-6xl text-red-600">Communities</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table table-auto w-full">
                <thead class="text-left">
                    <tr>
                        <th class="w-16">ID</th>
                        <th class="w-48">ชื่อ</th>
                        <th class="w-32">ละติจูด (lat)</th>
                        <th class="w-32">ลองจิจูด (long)</th>
                        <th class="w-32">อำเภอ</th>
                        <th class="w-32">จังหวัด</th>
                    </tr>
                </thead>
                <tbody class="text-left">
                    @foreach ($Communities as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->lat }}</td>
                        <td>{{ $item->long }}</td>
                        <td>{{ $item->district }}</td>
                        <td>{{ $item->province }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
