@extends('backend.layouts.app')

@section('title','Kelola Metadata')

@section('content')
<div class="card">
    <div class="card-body">

        <h5>{{ $data->title }}</h5>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="mdi mdi-alert-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form method="POST"
              action="{{ route('backend.metadata.update',$data->uuid) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" 
                    class="form-control"
                    value="{{ optional($data->currentMetadata?->identification)->title }}">
            </div>

            <div class="mb-3">
                <label>Abstract</label>
                <textarea name="abstract" class="form-control">
{{ optional($data->currentMetadata?->identification)->abstract }}
                </textarea>
            </div>

            <div class="mb-3">
                <label>Lineage</label>
                <textarea name="lineage" class="form-control">
{{ optional($data->currentMetadata?->quality)->lineage }}
                </textarea>
            </div>

            <div class="mb-3">
                <label>Distribution Format</label>
                <input type="text" name="distribution_format"
                    class="form-control"
                    value="{{ optional($data->currentMetadata?->distribution)->distribution_format }}">
            </div>

            <div class="mb-3">
    <label>Organization</label>
    <input type="text" name="organization" class="form-control"
        value="{{ optional($data->currentMetadata?->contacts->first())->organization }}">
</div>

<div class="mb-3">
    <label>Contact Name</label>
    <input type="text" name="individual_name" class="form-control"
        value="{{ optional($data->currentMetadata?->contacts->first())->individual_name }}">
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
        value="{{ optional($data->currentMetadata?->contacts->first())->email }}">
</div>

<div class="mb-3">
    <label>Role</label>
    <input type="text" name="role" class="form-control"
        value="{{ optional($data->currentMetadata?->contacts->first())->role }}">
</div>

            <button class="btn btn-success">
                Simpan Metadata
            </button>

        </form>

    </div>
</div>
@endsection