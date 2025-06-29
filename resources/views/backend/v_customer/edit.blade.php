@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Edit Data</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.customer.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" value="{{ $customer->user->nama }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $customer->user->email }}" class="form-control">
                    </div>
                    <!-- Tambahkan field lain sesuai kebutuhan -->
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('backend.customer.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
