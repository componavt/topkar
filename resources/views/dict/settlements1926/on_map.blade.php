@extends('layouts.master')

@section('headTitle', trans('navigation.on_map'))
@section('header', trans('navigation.settlements1926'))

@section('headExtra')
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
          integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
          crossorigin="">
    {!! css('select') !!}
    {!! css('map') !!}
@endsection

@section('search_form')
    <h2>{{ __('toponym.output_settlements_on_map') }}</h2>

    @include('dict.settlements1926._form_search', ['search_route' => 'settlements1926.on_map'])

    <div class="row" style="line-height: 26px;">
        <div class="col-sm-6">
            @if ($show_count == $total_rec)
                @include('widgets.found_records', ['n_records' => $show_count])
            @else
                <p>{!! __('toponym.found_from', ['show_count' => number_format($show_count, 0, ',', ' '),
                                                'total' => number_format($total_rec, 0, ',', ' ')]) !!}</p>
            @endif
        </div>

        <div class="col-sm-6 output_in">
            <a class="big" href="{{ route('settlements1926.index').$args_by_get }}">
                {!! __('toponym.back_to_index') !!}
            </a>
        </div>
    </div>

    @if (!$show_count && $total_rec)
        <p>{{ __('toponym.no_results_with_coords') }}</p>
    @endif
@endsection

@section('wide-block')
    @if ($show_count)
        <div id="mapid" style="width: 100%; height: 600px;"></div>
    @endif
@endsection

@section('footScriptExtra')
    {!! js('select2.min') !!}
    {!! js('lists') !!}

    @if ($show_count)
        @include('widgets.leaflet.objs_on_map_claster')
    @endif
@endsection

@section('jqueryFunc')
    $('.select-region').select2({allowClear: false, placeholder: '{{ __('toponym.region') }}'});
    selectDistrict1926('search_regions', '{{app()->getLocale()}}', '{{ __('toponym.district1926') }}', false);
    selectSelsovet1926('search_regions', 'search_districts1926', '{{app()->getLocale()}}', '{{ __('toponym.selsovet1926') }}', false);
@endsection
