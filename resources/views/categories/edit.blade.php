@extends('layouts.app')

@section('content')

<h4>Edit Category</h4>

<div class="card">
    <div class="card-body">

        <form action="{{ route('categories.update',$category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name"
                       value="{{ $category->name }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $category->status ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="0" {{ !$category->status ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back</a>

        </form>

    </div>
</div>

@endsection
