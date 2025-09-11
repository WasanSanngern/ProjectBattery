@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h2 class="display-6">รายการลูกค้า</h2>
    <br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ชื่อ</th>
                <th>เบอร์โทร</th>
                <th>ที่อยู่</th>
                <th>อีเมล</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>{{ $customer->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection