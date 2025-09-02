@extends('layouts.frontend')

@section('title', $page->title ?? 'Welcome to Raj Security Services')

@section('content')
<div class="container-fluid p-0">
    {!! $page->content !!}
</div>
@endsection
