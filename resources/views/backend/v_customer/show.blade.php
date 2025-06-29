@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Detail Data</h5>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $customer->user->nama }}</p>
                <p><strong>Email:</strong> {{ $customer->user->email }}</p>
                <!-- Tambahkan data lain sesuai kebutuhan -->
                <a href="{{ route('backend.customer.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
