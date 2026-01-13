@extends('layouts.app')

@section('content')
<div id="shopping-list"></div>
@endsection

@push('scripts')
@vite('resources/js/app.jsx')
@endpush
