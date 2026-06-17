@section('scripts')
    <script>
        $('#datepicker').datepicker(
        {
            format: 'yyyy/mm/dd',
            autoclose: true,
            enableOnReadonly:true,
            todayBtn:true,
            todayHighlight:true,
            endDate:"0d"
        });
    </script>
@endsection
