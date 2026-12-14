@extends('viewParts.layout')

@section('title')
    Homepage
@endsection

@section('content')
    @livewire('detail-movie', ['id' => $id])
@endsection
