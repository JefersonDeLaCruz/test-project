@extends('layout.base')

@section('title', 'Home')
@section('navbar')
    @include('layout.navbar')
@endsection
@section('content')

    <div class="flex justify-center items-center h-screen">
        <h1 class="text-4xl font-bold">Home</h1>

        <button class="btn btn-primary">Primary</button>
    </div>
    
    <div class="flex justify-center items-center h-screen">
        <h1 class="text-4xl font-bold">Home</h1>

        <button class="btn btn-error">Error</button>
    </div>
@endsection 