@extends('Boundary.View.admin.layouts.app')

@section('title', 'Edit Seminar')

@section('content')
<a href="{{ route('admin.seminar.index') }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>
<h1 class="text-xl sm:text-2xl font-bold mt-2 mb-6">Edit Seminar</h1>
<div class="bg-white rounded-xl shadow-sm p-5 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ route('admin.seminar.update', $seminar->id) }}">
        @csrf @method('PUT')
        @include('Boundary.View.admin.seminar._form', ['seminar' => $seminar])
        <button type="submit" class="mt-6 bg-primary hover:bg-primary-dark text-white px-6 h-12 rounded-xl font-semibold">Perbarui</button>
    </form>
</div>
@endsection
