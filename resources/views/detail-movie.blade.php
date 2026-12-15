@extends('viewParts.layout')

@section('title')
    Details
@endsection

@section('content')
    @livewire('detail-movie', ['id' => $id])
@endsection
