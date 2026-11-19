@extends('layouts.app')

@section('title', __('messages.errors.500'))

@section('content')
    <x-error-panel code="500" />
@endsection
