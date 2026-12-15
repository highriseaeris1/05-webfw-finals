@extends('layouts.app')

@section('title', __('ui.errors.404.title'))

@section('content')
    @include('partials.error-page', [
        'code' => 404,
        'subtitle' => __('ui.errors.shared.subtitle_site'),
        'heading' => __('ui.errors.404.heading'),
        'body' => __('ui.errors.404.body'),
        'brandUrl' => route('beranda'),
        'actionUrl' => route('beranda'),
        'actionLabel' => __('ui.errors.404.action'),
    ])
@endsection
