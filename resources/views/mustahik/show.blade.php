@extends('layouts.app')
@section('content')
<h3>Detail Mustahik #{{ $m->id }}</h3>
<ul class="list-group mb-3">
  <li class="list-group-item">Nama: {{ $m->nama }}</li>
  <li class="list-group-item">Pendapatan: {{ number_format($m->pendapatan,0,',','.') }}</li>
  <li class="list-group-item">Tanggungan: {{ $m->tanggungan }}</li>
  <li class="list-group-item">Label: {{ $m->label }} (Confidence: {{ $m->confidence ?? '-' }})</li>
</ul>
<a href="{{ route('mustahik.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
