@extends('layouts.front')

@section('title', $product->name)

@section('content')
    <div class="container mt-5 pt-4">
        <div class="row featurette align-items-center">
            <div class="col-md-5 mb-4 text-center">
                <svg class="bd-placeholder-img img-fluid rounded" width="400" height="400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ $product->name }}" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#eee"/></svg>
            </div>
            <div class="col-md-7">
                <a href="{{ url('category/'.$product->category_id) }}" class="badge text-bg-secondary text-decoration-none mb-2">{{ $product->category->name }}</a>
                <h1 class="fw-normal">{{ $product->name }}</h1>
                <p class="lead">{{ $product->description }}</p>
                <p class="fs-3 fw-bold text-primary">{{ number_format($product->price, 2) }} ₪</p>
                <p>
                    @if($product->quantity > 0)
                        <span class="text-success">متوفر ({{ $product->quantity }} قطعة)</span>
                    @else
                        <span class="text-danger">غير متوفر حاليًا</span>
                    @endif
                </p>
                <a href="{{ url('/') }}" class="btn btn-secondary">رجوع إلى المنتجات</a>
            </div>
        </div>

        <hr class="featurette-divider">
    </div>
@endsection
