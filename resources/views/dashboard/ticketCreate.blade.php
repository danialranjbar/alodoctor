@extends('dashboard.dashboard')
@section('mobileButtons')
    <a href="{{route('dashboard.ticket.create')}}" class="danielbtn ">
        تیکت جدید
    </a>
    <a href="{{route('dashboard.ticket.index')}}" class="danielbtn deactivebtn">
        تاریخچه تیکت
    </a>
@endsection

@section('leftPanel')
    <x-dashboard.subcomponents.ticket-new-main/>
@endsection
