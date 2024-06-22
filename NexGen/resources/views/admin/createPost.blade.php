@extends('layouts.index')

@section('content')
<div class="container">
    <div class="form-container">
        <h1>Create New Blog Post</h1>


        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.Blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control">
            </div>
            <div class="form-group">
                <label for="content">Content1</label>
                <textarea id="content" name="content1" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="content">Subtitle1</label>
                <input type="text" id="subtitle1" name="subtitle1" class="form-control">
            </div>
            <div class="form-group">
                <label for="content">Content2</label>
                <textarea id="content" name="content2" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="content">Content3</label>
                <textarea id="content" name="content3" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="content">Subtitle2</label>
                <input type="text" id="subtitle2" name="subtitle2" class="form-control">
            </div>
            <div class="form-group">
                <label for="content">Content4</label>
                <textarea id="content" name="content4" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" class="form-control">
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" class="form-control">
            </div>
            <button type="submit" class="btn-submit">Submit</button>
        </form>
    </div>
</div>

@endsection