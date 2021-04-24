@extends("layouts.plantilla")
@section("cabecera")
@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>VISOR DE REPORTES</h4></div>
    @if(!isset($_GET['_token']) or empty($_GET['_token']))
    <form class="form-inline" method="get" action="">
        <div class="form-group mb-2">
            @csrf
            <label for="static_doc_token">Token de Autenticidad</label>
            <label for="static_doc_token" class="sr-only">Token de Autenticidad</label>
            <input type="text" readonly class="form-control-plaintext" id="static_doc_token" value="{{$doc_data["doc_token"]}}">
        </div>
        <button type="submit" class="btn btn-primary mb-2">Comprobar autenticidad</button>
    </form>
    @else
    <table>
        <tr>
            <td>Token Auten.:</td>
            <td>{{$doc_data["doc_token"]}}</td>
        </tr>
        <tr>
            <td>Tipo:</td>
            <td>{{$doc_data["doc_type"]}}</td>
        </tr>
        <tr>
            <td>Propietario:</td>
            <td>{{$doc_data["doc_owner"]}}</td>
        </tr>
        <tr>
            <td>Fecha creación:</td>
            <td>{{$doc_data["doc_created_at"]}}</td>
        </tr>
    </table>
    <div class="document">
        <embed src="http://localhost:8084/doc_files/{{$doc_data["doc_token"]}}.pdf" type="application/pdf" width="100%" height="600px" />
    </div>
    @endif
</div>


@endsection

@section("pie")
@endsection
