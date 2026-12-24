        {!! Form::open(['url' => route($search_route ?? 'settlements.index'),
                             'method' => 'get'])
        !!}
<div class="row">
    <div class="{{ !empty($show_coordinates_filter) ? 'col-md-3' : 'col-md-4' }}">
        @include('widgets.form.formitem._text',
                ['name' => 'search_name',
                 'value' => $url_args['search_name'],
                 'attributes' => ['placeholder' => trans('toponym.name')],
                ])
    <!-- 'special_symbol' => true,
                 //'help_func' => "callHelp('help-text-fields')",
    -->
    </div>
    <div class="{{ !empty($show_coordinates_filter) ? 'col-md-3' : 'col-md-4' }}">
        @include('widgets.form.formitem._select2',
                ['name' => 'search_regions',
                 'values' => $region_values,
                 'value' => $url_args['search_regions'],
                 'class'=>'select-region form-control'
                 ])
    </div>
    <div class="{{ !empty($show_coordinates_filter) ? 'col-md-3' : 'col-md-4' }}">
        <!-- District1926 -->
        @include('widgets.form.formitem._select2',
                ['name' => 'search_districts',
                 'values' => $district_values,
                 'value' => $url_args['search_districts'],
                 'class'=>'select-district form-control'
        ])
    </div>
@if (!empty($show_coordinates_filter))
    <div class="col-md-3">
        @include('widgets.form.formitem._select2', [
            'name' => 'search_coordinates',
            'values' => trans('toponym.coordinates_filter_values'),
            'value' => $url_args['search_coordinates'] ?? '',
            'is_multiple' => false,
            'class' => 'select-coordinates form-control',
        ])
    </div>
@elseif (!empty($url_args['search_coordinates']))
    {!! Form::hidden('search_coordinates', $url_args['search_coordinates']) !!}
@endif
</div>
@include('widgets.form._output_fields')
        {!! Form::close() !!}
