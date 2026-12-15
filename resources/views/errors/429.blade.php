@extends('layouts.app')

@section('title', __('ui.errors.429.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 429,
        'subtitle' => __('ui.errors.shared.subtitle_site'),
        'heading' => __('ui.errors.429.heading'),
        'body' => __('ui.errors.429.body'),
        'brandUrl' => route('beranda'),
        'actionUrl' => route('beranda'),
        'actionLabel' => __('ui.errors.429.action'),
    ])
@endsection
