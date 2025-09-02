@extends('layouts.admin')

@section('title', 'View Page - ' . $page->title)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">View Page</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Edit Page
            </a>
            <a href="{{ route('page.show', $page->slug) }}" 
               class="btn btn-success" 
               target="_blank">
                <i class="fas fa-external-link-alt me-1"></i>View Live
            </a>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Pages
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Page Content</h5>
            </div>
            <div class="card-body">
                <h3>{{ $page->title }}</h3>
                <div class="content mt-3">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Page Information</h6>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Title:</dt>
                    <dd class="col-sm-8">{{ $page->title }}</dd>

                    <dt class="col-sm-4">Slug:</dt>
                    <dd class="col-sm-8"><code>{{ $page->slug }}</code></dd>

                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $page->is_active ? 'success' : 'secondary' }}">
                            {{ $page->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Sort Order:</dt>
                    <dd class="col-sm-8">{{ $page->sort_order }}</dd>

                    <dt class="col-sm-4">Created:</dt>
                    <dd class="col-sm-8">{{ $page->created_at->format('M d, Y g:i A') }}</dd>

                    <dt class="col-sm-4">Updated:</dt>
                    <dd class="col-sm-8">{{ $page->updated_at->format('M d, Y g:i A') }}</dd>
                </dl>
            </div>
        </div>

        @if($page->meta_description || $page->meta_keywords)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">SEO Information</h6>
            </div>
            <div class="card-body">
                @if($page->meta_description)
                    <div class="mb-3">
                        <strong>Meta Description:</strong>
                        <p class="text-muted mb-0">{{ $page->meta_description }}</p>
                    </div>
                @endif

                @if($page->meta_keywords)
                    <div>
                        <strong>Meta Keywords:</strong>
                        <p class="text-muted mb-0">{{ $page->meta_keywords }}</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.pages.edit', $page) }}" 
                       class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit Page
                    </a>
                    
                    <a href="{{ route('page.show', $page->slug) }}" 
                       class="btn btn-success" 
                       target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>View on Website
                    </a>
                    
                    <form action="{{ route('admin.pages.destroy', $page) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this page?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-1"></i>Delete Page
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
