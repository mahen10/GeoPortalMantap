@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Upload Data Spasial & Generate Metadata</h3>

    <form action="{{ route('metadata.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>File Spasial (shp/geojson/gpkg/tif)</label>
            <input type="file" name="file" class="form-control" />
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" />
        </div>

        <div class="mb-3">
            <label>Abstract</label>
            <textarea name="abstract" class="form-control">{{ old('abstract') }}</textarea>
        </div>

        <div class="mb-3">
            <label>KUGI Kategori</label>
            <input type="text" name="kugi_kategori" class="form-control" />
        </div>

        <div class="mb-3">
            <label>Keywords (comma separated)</label>
            <input type="text" name="keywords" class="form-control" />
        </div>

        <button class="btn btn-primary">Upload & Generate</button>
    </form>
</div>
@endsection
