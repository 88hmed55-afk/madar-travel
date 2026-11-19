@extends('layouts.app')

@section('title', __('messages.errors.403'))

@section('content')
    <x-error-panel code="403" />
@endsection
