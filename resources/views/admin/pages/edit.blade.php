@extends('layouts.admin')

@section('title', 'Edit Page - ' . $page->title)

@push('styles')
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
@endpush

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Page</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.pages.show', $page) }}" class="btn btn-info">
                <i class="fas fa-eye me-1"></i>View Page
            </a>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Pages
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pages.update', $page) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Page Title</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $page->title) }}" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" 
                                  name="content" 
                                  rows="15" 
                                  required>{{ old('content', $page->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Page Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="is_active" 
                                           name="is_active" 
                                           value="1" 
                                           {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" 
                                       class="form-control @error('sort_order') is-invalid @enderror" 
                                       id="sort_order" 
                                       name="sort_order" 
                                       value="{{ old('sort_order', $page->sort_order) }}" 
                                       min="0">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">SEO Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                          id="meta_description" 
                                          name="meta_description" 
                                          rows="3">{{ old('meta_description', $page->meta_description) }}</textarea>
                                @error('meta_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input type="text" 
                                       class="form-control @error('meta_keywords') is-invalid @enderror" 
                                       id="meta_keywords" 
                                       name="meta_keywords" 
                                       value="{{ old('meta_keywords', $page->meta_keywords) }}">
                                @error('meta_keywords')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

<div class="form-check mt-2">
    <input class="form-check-input" type="checkbox" name="show_in_footer_links" id="show_in_footer_links"
        value="1" {{ old('show_in_footer_links', $page->show_in_footer_links ?? 0) ? 'checked' : '' }}>
    <label class="form-check-label" for="show_in_footer_links">
        Show in Footer (Quick Links)
    </label>
</div>
<div class="form-check mt-2">
    <input class="form-check-input" type="checkbox" name="show_in_header" id="show_in_header"
        value="1" {{ old('show_in_header', $page->show_in_header ?? 0) ? 'checked' : '' }}>
    <label class="form-check-label" for="show_in_header">
        Show in Header Menu
    </label>
</div>

<div class="form-check mt-2">
    <input class="form-check-input" type="checkbox" name="show_in_footer_services" id="show_in_footer_services"
        value="1" {{ old('show_in_footer_services', $page->show_in_footer_services ?? 0) ? 'checked' : '' }}>
    <label class="form-check-label" for="show_in_footer_services">
        Show in Footer (Services)
    </label>
</div>


                    <div class="mt-3 d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Page
                        </button>
                        <a href="{{ route('admin.pages.show', $page) }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    CKEDITOR.replace('content', {
        height: 400,
        filebrowserUploadUrl: "{{ route('admin.pages.update', $page) }}",
        filebrowserUploadMethod: 'form'
    });
</script>
@endpush
