@extends('layouts.admin')

@section('title', 'المنتجات')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">المنتجات</h1>
        <a href="{{ url('admin/products/create') }}" class="btn btn-sm btn-primary">إضافة منتج</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-sm align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الصنف</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td class="text-nowrap">{{ number_format($product->price, 2) }} ₪</td>
                        <td>{{ $product->quantity }}</td>
                        <td class="text-nowrap">
                            <a href="{{ url('admin/products/'.$product->id.'/edit') }}" class="btn btn-info btn-sm">تعديل</a>
                            <form action="{{ url('admin/products/'.$product->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if($products->count() == 0)
                    <tr><td colspan="6" class="text-center text-muted py-4">لا توجد منتجات بعد.</td></tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
@endsection
