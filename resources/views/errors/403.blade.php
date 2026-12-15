@extends('layouts.app')

@section('title', __('ui.errors.403.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 403,
        'subtitle' => __('ui.errors.shared.subtitle_panel'),
        'heading' => __('ui.errors.403.heading'),
        'body' => __('ui.errors.403.body'),
        'brandUrl' => route('dashboard'),
        'actionUrl' => route('dashboard'),
        'actionLabel' => __('ui.errors.403.action'),
    ])
@endsection
