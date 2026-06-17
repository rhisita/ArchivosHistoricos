@extends('layouts.admin')
@section('contenido')
	<div class="row">
		<div class="col-lg-6 col-md-6 col sm-6 col-xs-12">
		<h3><u><b>REGISTRAR NUEVA PERSONERIA</b></u></h3>
		@include('partials.form-errors')

		{!!Form::open(array('url'=>'archivos/personeria','method'=>'POST','autocomplete'=>'off','files'=>'true'))!!}
			{{Form::token()}}

				@include('archivos.personeria._form-fields')

        		<div>
        			<p class="bg-warning">* Campos Obligatorios</p>
        		</div>

				@include('partials.form-buttons')

		{!!Form::close()!!}

		</div>
	</div>
@endsection

@include('partials.datepicker-script')
