<div class="form-group">
	<label for="hoja_ruta">Hoja de Ruta:</label>
	<input type="text" name="hoja_ruta" value="{{ old('hoja_ruta', $personeria->hoja_ruta ?? '') }}" placeholder="hoja de ruta..." class="form-control">
</div>
<div class="form-group">
	<label for="nombre">Nombre Personería:</label>
	<input type="text" name="nombre" value="{{ old('nombre', $personeria->nombre ?? '') }}" placeholder="Nombre..." class="form-control">
</div>

<div class="form-group">
	<label form="fecha_creacion">Fecha de Creacion del Documento:</label>
	<div class="input-group date">
		<input type="text" class="form-control" id="datepicker" required value="{{ old('fecha_creacion', $personeria->fecha_creacion ?? '2018-01-01') }}" name="fecha_creacion" readonly="readonly">
		<div class="input-group-addon">
			<i class="fa fa-calendar"></i>
		</div>
	</div>
</div>

<div class="form-group">
	<label for="representante_legal">Representante Legal:</label>
	<input type="text" name="representante_legal" value="{{ old('representante_legal', $personeria->representante_legal ?? '') }}" placeholder="Representante Legal..." class="form-control">
</div>

<div class="form-group">
	<label for="institucion_solicitante">Institucion/Entidad Solicitante:</label>
	<input type="text" name="institucion_solicitante" value="{{ old('institucion_solicitante', $personeria->institucion_solicitante ?? '') }}" placeholder="Institucion Solicitante..." class="form-control">
</div>

<div class="form-group">
	<label for="domicilio">Domicilio:</label>
	<input type="text" name="domicilio" value="{{ old('domicilio', $personeria->domicilio ?? '') }}" placeholder="Domicilio..." class="form-control">
</div>

<div class="form-group">
	<label for="archivo">Archivo:</label>
	<input type="file" name="archivo">
</div>
