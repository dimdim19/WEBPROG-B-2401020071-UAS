@extends('layouts.app')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div class="breadcrumb">Home › {{ $location }}</div>
        <h1>Streetfood di {{ $location }}</h1>
    </div>

    @if ($streetfoods->count() == 0)
        <p>Belum ada streetfood di lokasi ini.</p>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;">
            @foreach ($streetfoods as $item)
                <div style="
                    background:white;
                    border-radius:12px;
                    box-shadow:0 6px 15px rgba(0,0,0,.08);
                    overflow:hidden;
                ">
                    <img src="{{ $item->image }}"
                         style="width:100%;height:180px;object-fit:cover;">

                    <div style="padding:15px;">
                        <h3>{{ $item->name }}</h3>
                        <p style="color:#777">{{ $item->location }}</p>

                        <a href="/streetfood/{{ $item->id }}"
                           style="display:inline-block;margin-top:10px;color:#2563eb;">
                           Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
