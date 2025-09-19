@extends('backend.layout')

@section('content')
  <div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Item Detail</h1>
    <p>{{ $item->category->name }}</p>
    <p>{{ $item->price }}</p>
    <p>{{ $item->description }}</p>
    <img src="{{asset($item->image)}}" alt="Item Image" class="img-fluid">
  </div>
@endsection