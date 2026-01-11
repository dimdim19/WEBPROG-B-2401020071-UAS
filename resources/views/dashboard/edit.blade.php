@extends('layouts.app')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div class="breadcrumb">Streetfood › Edit</div>
        <h1>Edit Streetfood</h1>
    </div>

    <form action="/streetfood/update/{{ $streetfood->id }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Tempat *</label>
                <input type="text" name="name" value="{{ $streetfood->name }}">
            </div>

            <div class="form-group">
                <label>Lokasi *</label>
                <select name="location">
                    <option {{ $streetfood->location=='Denpasar'?'selected':'' }}>Denpasar</option>
                    <option {{ $streetfood->location=='Tabanan'?'selected':'' }}>Tabanan</option>
                </select>
            </div>

            <div class="form-group form-full">
                <label>Gambar</label>
                <div class="upload-box">
                    <input type="text" name="image" value="{{ $streetfood->image }}">
                </div>
            </div>

            <div class="mb-3">
                <label>No Telepon</label>
                <input type="text"
                    name="no_tlp"
                    class="form-control"
                    value="{{ old('no_tlp', $streetfood->no_tlp) }}"
                    required>
            </div>

            <div class="form-group form-full">
                <label>Deskripsi</label>
                <textarea name="description">{{ $streetfood->description }}</textarea>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Update</button>
            <a href="/dashboard" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
