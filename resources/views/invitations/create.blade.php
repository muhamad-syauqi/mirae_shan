@extends('layouts.app')
@section('title', 'Buat Undangan')
@section('page', 'Buat Undangan')
@section('content')
<form method="post" action="{{ route('invitations.store') }}" enctype="multipart/form-data">
  @include('invitations._form', ['inv' => null])
</form>
@endsection