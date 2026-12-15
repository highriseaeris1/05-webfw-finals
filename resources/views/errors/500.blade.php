@extends('layouts.app')

@section('title', __('ui.errors.500.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 500,
        'subtitle' => __('ui.errors.shared.subtitle_site'),
        'heading' => __('ui.errors.500.heading'),
        'body' => __('ui.errors.500.body'),
        'brandUrl' => url('/'),
        'actionUrl' => url('/'),
        'actionLabel' => __('ui.errors.500.action'),
    ])
@endsection
