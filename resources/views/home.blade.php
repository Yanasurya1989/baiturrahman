@extends('layouts.app')

@section('title', 'Beranda Kajian Islam')

@section('content')
    {{-- Hero --}}
    @include('partials.hero')

    {{-- Units --}}
    @include('partials.units')

    {{-- About --}}
    @include('partials.about')


    {{-- Kajian Artikel --}}
    <div class="container my-5">
        @include('partials.kajian-artikel')

        {{-- Kajian Video --}}
        @include('partials.kajian-video')
    </div>

    {{-- Denah --}}
    @include('partials.denah')

@endsection
