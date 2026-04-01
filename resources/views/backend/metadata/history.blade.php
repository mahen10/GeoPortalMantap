@extends('backend.layouts.app')

@section('title','Riwayat Metadata')

@section('content')

<div class="page-content-wrapper">

<div class="card">
<div class="card-body">

<h4 class="mb-3">
Riwayat Metadata
</h4>

<div class="mb-3">
<b>Layer :</b> {{ $data->title }}
</div>

<table class="table table-bordered">

<thead class="table-light">
<tr>
<th width="80">Version</th>
<th width="120">Completeness</th>
<th width="120">Status</th>
<th width="180">Tanggal</th>
<th width="120">Action</th>
</tr>
</thead>

<tbody>

@foreach($versions as $v)

<tr>

<td>
v{{ $v->version_number }}
</td>

<td>

<div class="progress" style="height:8px">
<div class="progress-bar bg-success"
style="width:{{ $v->completeness }}%">
</div>
</div>

{{ $v->completeness }} %

</td>

<td>

@if($v->is_current)
<span class="badge bg-success">Current</span>
@else
<span class="badge bg-secondary">Old</span>
@endif

</td>

<td>
{{ $v->created_at }}
</td>

<td>

@if(!$v->is_current)

<form method="POST"
action="{{ route('backend.metadata.restore',$v->uuid) }}">

@csrf

<button class="btn btn-sm btn-warning">
Jadikan Current
</button>

</form>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

<a href="{{ route('backend.metadata.edit',$data->uuid) }}"
class="btn btn-primary">

Kembali ke Metadata

</a>

</div>
</div>

</div>

@endsection