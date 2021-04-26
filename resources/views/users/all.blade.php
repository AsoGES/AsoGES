@extends("layouts.plantilla")
@section("cabecera")
@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>CONSULTAR USUARIOS {{$_SESSION["token"]}}</h4></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group mr-2">
            <button class="btn btn-sm btn-outline-secondary"><a href="/users/create">Alta nuevo usuario</a></button>
        </div>
        
        <div class="btn-group mr-2">
            <button class="btn btn-sm btn-outline-secondary">Imprimir</button>
            <button class="btn btn-sm btn-outline-secondary">Exportar</button>
        </div>
        
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <span data-feather="calendar"></span>
            Estado
        </button>
        
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col"><input type="checkbox" onClick="toggle(this)"/></th>
                <th scope="col">#</th>
                <th scope="col">Usuario</th>
                <th scope="col">Tipo</th>
                <th scope="col">Estado</th>
                <th scope="col">Socio</th>
                <th scope="col">Fecha alta</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <script>
            function toggle(source) {
                checkboxes = document.getElementsByName('check_selected_dynamic');

                for (var i = 0, n = checkboxes.length; i < n; i++) {
                    checkboxes[i].checked = source.checked;
                }

            }
        </script>
        <tbody>
            @foreach ($arreglo as $post) 
            <tr>
                <td></td>
                <td><input class="form-check-input" type="checkbox" value="" id="check_selected" name="check_selected_dynamic"></td>
                <td>{{$post['id']}}</td>
                <td>{{"@".$post['username']}}</td>
                <td>{{$post['type_name']}}</td>

                @if($post['status_name']=="Habilitado")
                <td><a href="{{env('ASOGES_URL')}}/users/edit/{{$post['id']}}/status_to/2" class="btn btn-success">Habilitado</a></td>
                @elseif($post['status_name']=="Deshabilitado")
                <td><a href="{{env('ASOGES_URL')}}/users/edit/{{$post['id']}}/status_to/1" class="btn btn-danger active">Deshabilitado</a></td>  
                @else
                <td><a href="" class="btn btn-danger active" disabled="disabled">{{$post['status_name']}}</a></td>  
                @endif

                <td>
                    <!--<a href="{{env('ASOGES_URL')}}/partners/view/{{$post['partner_id']}}" class="btn btn-info">Ver socio</a>-->
                    <a href="{{env('ASOGES_URL')}}/partners/view/{{$post['partner_id']}}" title="Ver socio">
                        <img alt="imagen html de ejemplo" src="/storage/ver.png" width="58" height="35" />
                    </a>
                </td>
                <td>{{$post['created_at']}}</td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="{{env('ASOGES_URL')}}/users/view/{{$post['id']}}">Ver usuario</a>
                            <a class="dropdown-item" href="{{env('ASOGES_URL')}}/users/edit/{{$post['id']}}">Editar usuario</a>
                            <a class="dropdown-item" href="{{env('ASOGES_URL')}}/users/delete/{{$post['id']}}">Borrar usuario</a>
                           <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="/reports/create/info_user/{{$post['id']}}"  target="_blank">Reporte</a>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <nav aria-label="...">
        <ul class="pagination">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1">Anterior</a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled">
            <li class="page-item disabled"><a class="page-link" href="#">2</a></li>
            </li>
            <li class="page-item disabled"><a class="page-link" href="#">3</a></li>
            <li class="page-item disabled">
                <a class="page-link" href="#">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>


@endsection

@section("pie")
@endsection
