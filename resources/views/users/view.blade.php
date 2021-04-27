@extends("layouts.plantilla")
@section("cabecera")

@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>CONSULTAR USUARIOS {{$_SESSION["token"]}}</h4></div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Usuario</th>
                <th scope="col">Tipo</th>
                <th scope="col">Estado</th>
                <th scope="col">Socio</th>
                <th scope="col">Fecha alta</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$data['id']}}</td>
                <td>{{$data['username']}}</td>
                <td>{{$data['type_name']}}</td>

                @if($data['status_name']=="Habilitado")
                <td><a href="{{env('ASOGES_URL')}}/users/edit/{{$data['id']}}/status_to/2" class="btn btn-success">Habilitado</a></td>
                @else
                <td><a href="{{env('ASOGES_URL')}}/users/edit/{{$data['id']}}/status_to/1" class="btn btn-danger active">Deshabilitado</a></td>  
                @endif

                <td><a href="{{env('ASOGES_URL')}}/partners/view/{{$data['id']}}" class="btn btn-info">Ver socio</a></td>
                <td>{{$data['created_at']}}</td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="">Ver usuario</a>
                            <a class="dropdown-item" href="">Editar usuario</a>
                            <a class="dropdown-item" href="">Borrar usuario</a>
                           <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href=""  target="_blank">Reporte</a>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <div class="subtitulos"><h4>CONSULTAR SESIONES</h4></div>
    <div class="sessions_table">
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Ip</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($session_data))
                @foreach ($session_data as $sessions) 
                <tr>
                    <th scope="row">{{$sessions["id"]}}</th>
                    <td>{{$sessions["date"]}}</td>
                    <td>{{$sessions["status"]}}</td>
                    <td>{{$sessions["ip"]}}</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <th scope="row">---</th>
                    <td>---</td>
                    <td>---</td>
                    <td>---</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>


@endsection

@section("pie")
@endsection
