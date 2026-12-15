@extends('layouts.app')

@section('title', __('ui.errors.503.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 503,
        'subtitle' => __('ui.errors.shared.subtitle_site'),
        'heading' => __('ui.errors.503.heading'),
        'body' => __('ui.errors.503.body'),
        'brandUrl' => url('/'),
        'actionUrl' => null,
        'actionLabel' => null,
    ])
@endsection
