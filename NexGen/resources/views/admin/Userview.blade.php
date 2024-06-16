@extends('layouts.index')

@section('content')
<div class="container">
    <h1>{{ $message->name }}</h1><hr>
    <h3>{{ $message->subject }}</h3>
    <div class="author-website">
        <span class="author">By: {{ $message->email }} |</span>
        <span class="website">{{ $message->number }}</span>
    </div>
    <p>{{ $message->message }}</p><hr>
    <p class="published-date">Sent on: {{ $message->created_at }}</p>
</div>


@endsection