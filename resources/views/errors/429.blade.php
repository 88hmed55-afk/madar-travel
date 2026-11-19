@extends('layouts.app')

@section('title', __('messages.errors.429'))

@section('content')
    <x-error-panel code="429" />
@endsection
