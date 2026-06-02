@extends('admin.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Artikel</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Judul Artikel</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Pilih Tag</label>
                <div class="row">
                    @php $articleTags = $article->tags->pluck('id')->toArray(); @endphp
                    @foreach($tags as $tag)
                    <div class="col-md-3">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="custom-control-input" id="tag-{{ $tag->id }}"
                                {{ in_array($tag->id, old('tags', $articleTags)) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label>Konten</label>
                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="10">{{ old('content', $article->content) }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Gambar Sampul Saat Ini</label><br>
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" width="200" class="img-thumbnail mb-2">
                @else
                    <p class="text-muted">Tidak ada gambar.</p>
                @endif
                <input type="file" name="image" class="form-control-file @error('image') is-invalid @enderror">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection