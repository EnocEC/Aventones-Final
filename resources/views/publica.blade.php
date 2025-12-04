@extends('layout.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/publica.css') }}">
@endpush

@section('contenido')

<section class="title">
    <h1>Rides Disponibles</h1>
    <hr/>
</section>

<div class="container-info">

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
            <select name="ordenarPor" id="ordenarPor">
                <option value="fecha">Fecha</option>
                <option value="salida">Lugar de Origen</option>
                <option value="llegada">Lugar de Destino</option>
            </select>
        </div>

        <div>
            <label for="direccion">Orden:</label>
            <select name="direccion" id="direccion">
                <option value="ASC">Ascendente</option>
                <option value="DESC">Descendente</option>
            </select>
        </div>
    </div>

    <br>
</div>

<br><br>

<div class="table">
    <table>
        <thead>
            <tr>
                <th>From</th>
                <th>To</th>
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