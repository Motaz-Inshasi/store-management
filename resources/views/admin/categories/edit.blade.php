@extends('layouts.admin')

@section('title', 'تعديل صنف')

@section('content')
    <div class="pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">تعديل صنف</h1>
    </div>

    <div class="col-lg-8">
        <form action="{{ url('admin/categories/'.$category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">اسم الصنف</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            <a href="{{ url('admin/categories') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>
@endsection
