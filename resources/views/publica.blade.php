@extends('layout.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/publica.css') }}">
@endpush

@section('contenido')

@section('titulo')
<h1>Rides Disponibles</h1>
@endsection

@section('botonSesion')
<a href="/login" class="btn sesion">Iniciar Sesión</a>
@endsection

<form action="/publica" method="post" class="container-info">
    @csrf
    <div class="row dos">
        <div>
            <label>Salida</label>
            <input type="text" name="salida" class="partida">
        </div>

        <div>
            <label>Llegada</label>
            <input type="text" name="llegada" class="partida">
        </div>

    </div>

    <br>

    <div class="row dos">
        <div>
            <label for="ordenarPor">Buscar por:</label>
            <select name="ordenarPor" class="partida">
                <option value="fecha">Fecha</option>
                <option value="salida">Lugar de Origen</option>
                <option value="llegada">Lugar de Destino</option>
            </select>
        </div>

        <div>
            <label for="direccion">Orden:</label>
            <select name="direccion" class="partida">
                <option value="ASC">Ascendente</option>
                <option value="DESC">Descendente</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn">Buscar</button>

    <br>
</form>

<br><br>

<div class="table">
    <table>
        <thead>
            <tr>
                <th>Salida</th>
                <th>Llegada</th>
                <th>Asientos Disponibles</th>
                <th>Carro</th>
                <th>Costo</th>
                <th>Fecha</th>
                <th>Solicitar Viaje</th>
            </tr>
        </thead>

        <tbody>
            <tr>

            </tr>
        </tbody>
    </table>
</div>
<br>

@endsection