@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit User: {{ $user->name }}</h5>
                </div>
                <div class="card-body">

                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <div class="alert alert-info py-2 small">
                            <i class="bi bi-info-circle"></i> Kosongkan password jika tidak ingin menggantinya.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tetap">
                        </div>

                        <button type="submit" class="btn btn-warning w-100">Update Data</button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
