@extends('layouts.app')

@section('title', 'Tambah Worker - JokiPay')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus text-primary me-2"></i>Tambah Worker Baru
                </h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('workers.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Umur</label>
                            <input type="number" name="age" class="form-control" value="{{ old('age') }}" min="17" max="60" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Asal Daerah</label>
                            <input type="text" name="origin" class="form-control" value="{{ old('origin') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Worker Game</label>
                            <select name="game_expertise" class="form-control" required>
                                <option value="">Pilih Game</option>
                                <option value="Mobile Legends">Mobile Legends</option>
                                <option value="PUBG Mobile">PUBG Mobile</option>
                                <option value="Free Fire">Free Fire</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="3">{{ old('bio') }}</textarea>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('workers.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection