@include('widgets.leaflet.coords_from_click')

$('.select-geotype').select2({allowClear: true, placeholder: ''});
$('.select-etymology-nation').select2({allowClear: true, placeholder: ''});
$('.select-ethnos-territory').select2({allowClear: true, placeholder: ''});
$('.select-region').select2({allowClear: true, placeholder: ''});
$('.select-region1926').select2({allowClear: true, placeholder: ''});

selectSettlement('region_id', 'district_id', '{{app()->getLocale()}}', '', false, '.select-settlement', '#toponymForm');
selectDistrict('region_id', '{{app()->getLocale()}}', '', true, '.select-district', '#toponymForm');
selectDistrict1926('region1926_id', '{{app()->getLocale()}}', '', true, '.select-district1926', '#toponymForm');
selectSettlement('region_id', 'district_id', '{{app()->getLocale()}}', '', true, '.select-settlement', '#toponymForm');
selectSelsovet1926('region1926_id', 'district1926_id', '{{app()->getLocale()}}', '', true, '.select-selsovet1926', '#toponymForm');
selectSettlement1926('region1926_id', 'district1926_id', 'selsovet1926_id', '{{app()->getLocale()}}', '', true, '.select-settlement1926', '#toponymForm');

selectDistrict('region_id','{{app()->getLocale()}}','',true,'#modalAddSettlement #districts_0__id_','#modalAddSettlement');

$('#modalAddSettlement #region_id').on('change', function () {
    $('#modalAddSettlement #districts_0__id_')
        .val(null)
        .trigger('change.select2');
});

@for ($i=0; $i<4; $i++)
        selectStruct('structhiers_{{$i}}_', '{{app()->getLocale()}}', '', true, '.select-struct{{$i}}', '#toponymForm');
@endfor

<?php $i=1; ?>
@if ($action == 'edit')
    @foreach ($toponym->events as $event)
selectEventSettlement(null, '{{app()->getLocale()}}', '', false, '.select-event-place{{$i}}', '#toponymForm');
selectEventSettlement1926(null, '{{app()->getLocale()}}', '', false, '.select-event-place1926_{{$i}}', '#toponymForm');
selectInformant('{{app()->getLocale()}}', '', false, '.select-informant{{$i}}', '#toponymForm');
selectRecorder('{{app()->getLocale()}}', '', false, '.select-recorder{{$i++}}', '#toponymForm');
    @endforeach
@elseif(!empty($event_value))
    @foreach ($event_value as $event)
selectEventSettlement(null, '{{app()->getLocale()}}', '', false, '.select-event-place{{$i}}', '#toponymForm');
selectEventSettlement1926(null, '{{app()->getLocale()}}', '', false, '.select-event-place1926_{{$i}}', '#toponymForm');
selectInformant('{{app()->getLocale()}}', '', false, '.select-informant{{$i}}', '#toponymForm');
selectRecorder('{{app()->getLocale()}}', '', false, '.select-recorder{{$i++}}', '#toponymForm');
    @endforeach
@endif
selectEventSettlement(null, '{{app()->getLocale()}}', '', false, '.select-event-place{{$i}}', '#toponymForm');
selectEventSettlement1926(null, '{{app()->getLocale()}}', '', false, '.select-event-place1926_{{$i}}', '#toponymForm');
selectInformant('{{app()->getLocale()}}', '', false, '.select-informant{{$i}}', '#toponymForm');
selectRecorder('{{app()->getLocale()}}', '', false, '.select-recorder{{$i}}', '#toponymForm');

$('#add-record-place-row').on('click', function () {
    const template = document.getElementById('record-place-row-template');
    const num = Number(template.dataset.nextNum);
    const row_html = template.innerHTML.replace(/__ROW_NUM__/g, String(num));
    const locale = '{{ app()->getLocale() }}';

    template.insertAdjacentHTML('beforebegin', row_html);
    template.dataset.nextNum = String(num + 1);

    selectEventSettlement(null, locale, '', false, '.select-event-place' + num, '#toponymForm');
    selectEventSettlement1926(null, locale, '', false, '.select-event-place1926_' + num, '#toponymForm');
    selectInformant(locale, '', false, '.select-informant' + num, '#toponymForm');
    selectRecorder(locale, '', false, '.select-recorder' + num, '#toponymForm');
});
