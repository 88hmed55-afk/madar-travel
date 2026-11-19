@extends('layouts.app')

@section('title', __('messages.errors.503'))

@section('content')
    <x-error-panel code="503" />
@endsection
