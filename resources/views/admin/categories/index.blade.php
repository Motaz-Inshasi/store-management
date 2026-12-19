@extends('layouts.admin')

@section('title', 'الأصناف')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">الأصناف</h1>
        <a href="{{ url('admin/categories/create') }}" class="btn btn-sm btn-primary">إضافة صنف</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-sm align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>عدد المنتجات</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ url('admin/categories/'.$category->id.'/edit') }}" class="btn btn-info btn-sm">تعديل</a>
                            <form action="{{ url('admin/categories/'.$category->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('هل تريد حذف هذا الصنف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if($categories->count() == 0)
                    <tr><td colspan="4" class="text-center text-muted py-4">لا توجد أصناف بعد.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
