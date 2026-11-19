@extends('layouts.app')

@section('title', __('messages.errors.404'))

@section('content')
    <x-error-panel code="404" />
@endsection
