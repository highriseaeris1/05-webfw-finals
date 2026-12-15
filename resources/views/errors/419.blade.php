@extends('layouts.app')

@section('title', __('ui.errors.419.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 419,
        'subtitle' => __('ui.errors.shared.subtitle_panel'),
        'heading' => __('ui.errors.419.heading'),
        'body' => __('ui.errors.419.body'),
        'brandUrl' => route('login'),
        'actionUrl' => route('login'),
        'actionLabel' => __('ui.errors.419.action'),
    ])
@endsection
