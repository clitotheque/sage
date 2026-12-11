@extends('layouts.page')

@section('main')
    @include('partials.page-header')

    <h1>POUET0</h1>
    @if (!have_posts())
        <x-alert type="warning">
            {!! __('Sorry, no results were found.', 'sage') !!}
        </x-alert>

        {!! get_search_form(false) !!}
    @endif

    @while (have_posts())
        @php(the_post())
        @include('partials.content-search')
    @endwhile

    {!! get_the_posts_navigation() !!}
@endsection
