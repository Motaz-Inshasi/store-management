@extends('layouts.front')

@section('title', 'المنتجات')

@section('content')
    @if(!$currentCategory)
        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
                    <div class="container">
                        <div class="carousel-caption text-start">
                            <h1>مرحبًا بك في متجرنا.</h1>
                            <p>تصفح أحدث المنتجات بأسعار مناسبة.</p>
                            <p><a class="btn btn-lg btn-primary" href="#products">تصفح المنتجات</a></p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
                    <div class="container">
                        <div class="carousel-caption">
                            <h1>أصناف متنوعة.</h1>
                            <p>إلكترونيات، وملابس، وأدوات منزلية، وقرطاسية.</p>
                            <p><a class="btn btn-lg btn-primary" href="#products">اختر الصنف</a></p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
                    <div class="container">
                        <div class="carousel-caption text-end">
                            <h1>منتجات جديدة باستمرار.</h1>
                            <p>نضيف منتجات جديدة إلى المتجر بشكل دوري.</p>
                            <p><a class="btn btn-lg btn-primary" href="#products">شاهد الجديد</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">السابق</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">التالي</span>
            </button>
        </div>
    @endif

    <div class="container marketing @if($currentCategory) mt-5 pt-4 @endif" id="products">
        <h2 class="mb-3">
            @if($currentCategory)
                منتجات صنف: {{ $currentCategory->name }}
            @else
                جميع المنتجات
            @endif
        </h2>

        <div class="d-flex flex-wrap gap-2 mb-5">
            <a href="{{ url('/') }}" class="btn btn-sm {{ $currentCategory ? 'btn-outline-primary' : 'btn-primary' }}">الكل</a>
            @foreach($categories as $category)
                <a href="{{ url('category/'.$category->id) }}"
                   class="btn btn-sm {{ $currentCategory && $currentCategory->id == $category->id ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if($products->count() == 0)
            <div class="alert alert-info">لا توجد منتجات في هذا الصنف.</div>
        @else
            <div class="row">
                @foreach($products as $product)
                    <div class="col-lg-4">
                        <svg class="bd-placeholder-img rounded-circle" width="140" height="140" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ $product->name }}" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
                        <h2 class="fw-normal">{{ $product->name }}</h2>
                        <p class="text-muted mb-1">{{ $product->category->name }}</p>
                        <p>{{ $product->description }}</p>
                        <p class="fw-bold text-primary">{{ number_format($product->price, 2) }} ₪</p>
                        <p><a class="btn btn-secondary" href="{{ url('product/'.$product->id) }}">عرض التفاصيل</a></p>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">
                {{ $products->links() }}
            </div>
        @endif

        <hr class="featurette-divider">
    </div>
@endsection
