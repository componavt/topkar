@extends('layouts.wide_page')

@section('headExtra')
    {!! css('select') !!}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
             integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
             crossorigin=""/>
@endsection

@section('modals')
    @include('dict.toponyms.modals_for_edition', ['selsovet'=>null, 'settlement'=>null])
@endsection

@section('header', trans('navigation.toponyms'))

@include('dict.toponyms._'.$action)

@section('footScriptExtra')
    {!! js('select2.min') !!}
    {!! js('lists') !!}
    {!! js('special_symbols') !!}
    {!! js('toponym') !!}
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
       integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
       crossorigin=""></script>
@endsection
@section('jqueryFunc')
        @include('dict.toponyms._jquery_func_for_create_edit')
@stop
