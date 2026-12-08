@extends('layouts.app')

@section('content')
    @include('partials.hero')

    @include('partials.orbit-divider')

    @include('partials.learn-pcos')

    @include('partials.orbit-divider', ['flip' => true])

    @include('partials.screening-form')

    @include('partials.orbit-divider')

    @include('partials.healthy-closing')

    @include('partials.about-author')
@endsection
