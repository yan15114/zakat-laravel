@extends('layouts.app')
@section('content')
<h3>Daftar Mustahik (Ranking)</h3>

<table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th>#</th><th>Nama</th><th>Pendapatan</th><th>Tanggungan</th><th>Label</th><th>Confidence</th><th>Prioritas</th>
    </tr>
  </thead>
  <tbody>
    @foreach($list as $l)
    <tr>
      <td>{{ $l->id }}</td>
      <td><a href="{{ route('mustahik.show',$l->id) }}">{{ $l->nama ?? '-' }}</a></td>
      <td>{{ number_format($l->pendapatan,0,',','.') }}</td>
      <td>{{ $l->tanggungan }}</td>
      <td>
        @if($l->label == 'mustahik') <span class="badge bg-danger">Mustahik</span>
        @elseif($l->label == 'bukan_mustahik') <span class="badge bg-success">Bukan</span>
        @else <span class="badge bg-secondary">{{ $l->label }}</span>
        @endif
      </td>
      <td>{{ $l->confidence !== null ? number_format($l->confidence,2) : '-' }}</td>
      <td>
        @php
          $prior = 'Low';
          $class = 'bg-success';
          if($l->pred == 1 && $l->confidence !== null && $l->confidence >= 0.7) {
            $prior = 'High'; $class = 'bg-danger';
          } elseif($l->pred == 1 && $l->confidence !== null && $l->confidence >= 0.4) {
            $prior = 'Medium'; $class = 'bg-warning text-dark';
          } else {
            $prior = 'Low'; $class = 'bg-success';
          }
        @endphp
        <span class="badge {{ $class }}">{{ $prior }}</span>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="d-flex justify-content-center">
  {{ $list->links() }}
</div>
@endsection
