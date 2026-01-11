@extends('layouts.app')

@section('title', 'Daftar Streetfood')

@section('content')
    <h1>Daftar Streetfood</h1>

    <div style="display:flex;flex-wrap:wrap;gap:20px;">
        @foreach ($streetfoods as $streetfood)
            <div style="background:white;width:250px;border-radius:12px;overflow:hidden;box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                
                <img src="{{ $streetfood->image }}"
                     style="width:100%;height:160px;object-fit:cover;">

                <div style="padding:15px;">
                    <h3>{{ $streetfood->name }}</h3>
                    <p>{{ $streetfood->location }}</p>

                    <a href="/streetfood/{{ $streetfood->id }}">Detail</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
