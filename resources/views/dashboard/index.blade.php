@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard Streetfood</h1>

<a href="/dashboard/create" 
   style="display:inline-block;margin-bottom:20px;padding:10px 15px;background:#4caf50;color:white;border-radius:6px;text-decoration:none;">
   ➕ Tambah Tempat
</a>

<!-- Tabel streetfood dengan border yang lebih jelas -->
<table style="border-collapse: collapse; width: 100%; margin-top: 20px;">
    <thead>
        <tr>
            <th style="border: 1px solid #000; padding: 10px; background-color: #f2f2f2;">Gambar</th>
            <th style="border: 1px solid #000; padding: 10px; background-color: #f2f2f2;">Nama</th>
            <th style="border: 1px solid #000; padding: 10px; background-color: #f2f2f2;">Lokasi</th>
            <th style="border: 1px solid #000; padding: 10px; background-color: #f2f2f2;">No. Telepon</th>
            <th style="border: 1px solid #000; padding: 10px; background-color: #f2f2f2;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($streetfoods as $item)
        <tr>
            <td style="border: 1px solid #000; padding: 10px;">
                <img src="{{ $item->image }}" width="100" alt="Image">
            </td>
            <td style="border: 1px solid #000; padding: 10px;">{{ $item->name }}</td>
            <td style="border: 1px solid #000; padding: 10px;">{{ $item->location }}</td>
            <td style="border: 1px solid #000; padding: 10px;">{{ $item->no_tlp }}</td>
            <td style="border: 1px solid #000; padding: 10px;">
                <a href="/streetfood/edit/{{ $item->id }}" style="margin-right:8px;">
                    ✏ Edit
                </a>

                <a href="/menu/create/{{ $item->id }}"
                style="margin-right:8px;color:green;">
                    ➕ Menu
                </a>

                <form action="/streetfood/delete/{{ $item->id }}"
                    method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Yakin mau hapus?')">
                    @csrf
                    <button type="submit"
                            style="background:red;color:white;border:none;padding:5px 10px;border-radius:4px;">
                        🗑 Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
