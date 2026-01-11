@extends('layouts.app')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div class="breadcrumb">Streetfood › Create</div>
        <h1>Create Streetfood</h1>
    </div>

    <form action="/streetfood/store" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Tempat *</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Lokasi *</label>
                <select name="location" required>
                    <option value="">Pilih lokasi</option>
                    <option>Denpasar</option>
                    <option>Tabanan</option>
                </select>
            </div>

            <div class="form-group form-full">
                <label>Gambar</label>
                <div class="upload-box">
                    <input type="text" name="image" placeholder="https://example.com/image.jpg">
                </div>
            </div>

            <div class="mb-3">
                <label>No Telepon</label>
                <input type="text"
                    name="no_tlp"
                    class="form-control"
                    placeholder="Contoh: 08123456789"
                    required>
            </div>

            <div class="form-group form-full">
                <label>Deskripsi</label>
                <textarea name="description"></textarea>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Create</button>
            <a href="/dashboard" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
