@extends('dashboard.dashboard')

@section('mobileButtons')
    <a href="{{route('dashboard.ticket.create')}}" class="danielbtn deactivebtn">
        تیکت جدید
    </a>
    <a href="{{route('dashboard.ticket.index')}}" class="danielbtn ">
        تاریخچه تیکت
    </a>
@endsection

@section('leftPanel')
    <x-dashboard.subcomponents.ticket-history-main :tickets="$tickets"/>
@endsection
