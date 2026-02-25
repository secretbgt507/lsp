@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="container my-4">

    {{-- Header --}}
    <div class="text-center mb-4">
        <h2 class="mb-2">Tambah Buku</h2>
        <small class="text-muted">Masukkan data buku baru ke sistem</small>
    </div>

    {{-- Form --}}
    <div class="card">
        <div class="card-body">
            <form id="form-book" action="{{ route('books.store') }}" method="POST">
                @csrf

                {{-- Kode Buku --}}
                <div class="mb-3">
                    <label class="form-label">Kode Buku</label>
                    <input type="text"
                        name="book_code"
                        value="{{ old('book_code') }}"
                        class="form-control @error('book_code') is-invalid @enderror"
                        placeholder="AA456">
                    @error('book_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text"
                        name="title"
                        value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Contoh: Laravel Untuk Pemula">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Penulis --}}
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text"
                        name="author"
                        value="{{ old('author') }}"
                        class="form-control @error('author') is-invalid @enderror"
                        placeholder="Nama penulis">
                    @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Penerbit --}}
                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text"
                        name="publisher"
                        value="{{ old('publisher') }}"
                        class="form-control @error('publisher') is-invalid @enderror"
                        placeholder="Nama penerbit">
                    @error('publisher')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tahun --}}
                <div class="mb-4">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number"
                        name="year"
                        value="{{ old('year') }}"
                        max="{{ date('Y') }}"
                        class="form-control @error('year') is-invalid @enderror"
                        placeholder="2024">
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Simpan Button --}}
                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
