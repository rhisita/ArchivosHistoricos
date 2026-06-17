@extends('layouts.admin')
@section('contenido')
	<div class="row">
		<div class="col-lg-6 col-md-6 col sm-6 col-xs-12">
		<h3><u><b>EDITAR PERSONERIA:</b></u>  {{$personeria->nombre}}</h3>
		@include('partials.form-errors')

		{!!Form::model($personeria,['method'=>'PATCH','route'=>['personeria.update',$personeria->idpersoneria],'files'=>'true'])!!}
			{{Form::token()}}

				@include('archivos.personeria._form-fields')

				@include('partials.form-buttons')

		{!!Form::close()!!}

		</div>
	</div>
@endsection

@include('partials.datepicker-script')
