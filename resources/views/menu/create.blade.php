@extends('layouts.app')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div class="breadcrumb">Menu › Create</div>
        <h1>Tambah Menu – {{ $streetfood->name }}</h1>
    </div>

    <form action="/menu/store" method="POST">
        @csrf
        <input type="hidden" name="streetfood_id" value="{{ $streetfood->id }}">

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Menu *</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Harga *</label>
                <input type="number" name="harga" required>
            </div>

            <div class="form-group form-full">
                <label>Gambar</label>
                <div class="upload-box">
                    <input type="text" name="image" placeholder="https://...">
                </div>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Create</button>
            <a href="/dashboard" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
