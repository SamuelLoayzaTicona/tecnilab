@extends('layouts.app')

@section('content')

<h2>Auditoría</h2>

<table class="table">
<tr>
    <th>Usuario</th>
    <th>Acción</th>
    <th>Tabla</th>
    <th>Fecha</th>
</tr>

@foreach($logs as $l)
<tr>
    <td>{{ $l->id_usuario }}</td>
    <td>{{ $l->accion }}</td>
    <td>{{ $l->tabla_afectada }}</td>
    <td>{{ $l->fecha }}</td>
</tr>
@endforeach

</table>

@endsection