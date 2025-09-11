@extends('layouts.frontend')

@section('title', $page->title)
    <style>
    .service-img {
    height: 640px !important;
    transform: scale(1);
    transition: all 0.4s ease 0s;
}
ul {
    padding: 0!important;
    margin: 0!important;
    list-style: none!important;
}
.service-inner:hover .service-img {
     transform: none!important;
     transition: none!important;
}

.service-item {
    /*display: flex;*/
    flex-direction: column; /* Default for mobile */
    align-items: center;
    text-align: center;
}

@media (min-width: 768px) { /* For larger screens */
    .service-item {
        flex-direction: row;
        align-items: flex-start;
    }

    .service-img {
        flex: 1;
        height: 300px; /* Adjust height as needed */
        background-size: cover;
        background-position: center;
    }

    .service-details {
        flex: 1;
        padding: 20px;
        text-align: center;
    }
}
    </style>
@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-12 mx-auto">
            <h1 class="mb-4">{{ $page->title }}</h1>
            <div class="content">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
