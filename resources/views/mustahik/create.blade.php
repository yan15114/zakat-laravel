@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5>Input Mustahik</h5>
    <form method="POST" action="{{ route('mustahik.store') }}">
      @csrf
      <div class="mb-3">
        <label>Nama</label>
        <input name="nama" class="form-control" value="{{ old('nama') }}">
      </div>
      <div class="mb-3">
        <label>Pendapatan per bulan (IDR)</label>
        <input name="pendapatan" type="number" class="form-control" value="{{ old('pendapatan',500000) }}" required>
      </div>
      <div class="mb-3">
        <label>Jumlah tanggungan</label>
        <input name="tanggungan" type="number" class="form-control" value="{{ old('tanggungan',1) }}" required>
      </div>
      <div class="mb-3">
        <label>Kondisi Rumah</label>
        <select name="rumah" class="form-control">
          <option value="1">Tidak Layak</option>
          <option value="2" selected>Standar</option>
          <option value="3">Layak</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Status Pekerjaan</label>
        <select name="pekerjaan" class="form-control">
          <option value="0">Pengangguran</option>
          <option value="1" selected>Bekerja</option>
        </select>
      </div>
      <button class="btn btn-primary">Kirim ke ML</button>
    </form>
  </div>
</div>
@endsection
