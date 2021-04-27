@extends("layouts.plantilla")
@section("cabecera")
<!--<div class="titulos"><h1>SOCIOS</h1></div>-->
@endsection

@section("infoGeneral")
<script>
    function toggle(source) {
        checkboxes = document.getElementsByName('check_selected_dynamic');

        for (var i = 0, n = checkboxes.length; i < n; i++) {
            checkboxes[i].checked = source.checked;
        }

    }
</script>
<div class="contenido">
    <div class="subtitulos"><h4>CONSULTAR SOCIOS {{$_SESSION["token"]}}</h4></div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group mr-2">
            <form action="/partners/search" method="get">

                <input type="text" class="form-control" id="txtdocument" name="txtdocument" placeholder="Apellidos">
                </div>
        <div class="btn-group mr-2">
                <input type="text" class="form-control" id="txtdocument" name="txtdocument" placeholder="Documento">
                </div>
                <div class="btn-group mr-2">
                    <input type="submit" class="btn btn-sm btn-outline-secondary" value="Buscar">
                    </form>
                </div>
                <div class="btn-group mr-2">
                    <a href="/partners/create" class="btn btn-sm btn-outline-secondary">Alta nuevo socio</a>
                </div>

                <div class="btn-group mr-2">
                    <button class="btn btn-sm btn-outline-secondary" onclick="javascript:window.print()">Imprimir</button>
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
                            <th scope="col"><input type="checkbox" value="" id="check-selected" onClick="toggle(this)"></th>
                            <th scope="col">#</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Apellidos</th>
                            <th scope="col">Tipo Doc.</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Tipo Socio</th>
                            <th scope="col">Usuario</th>
                            <th scope="col"> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($arreglo as $post) 
                        <tr>
                            <td></td>
                            <td><input class="form-check-input" type="checkbox" value="" id="check-selected" name="check_selected_dynamic"></td>
                            <td>{{$post['id']}}</td>
                            <td>{{$post['name']}}</td>
                            <td>{{$post['surname']}}</td>
                            <td>{{$post['doc_type_name']}}</td>
                            <td><a href="{{env('ASOGES_URL')}}/partners/view/{{$post['id']}}">{{$post['document']}}</a></td>
                            <td>{{$post['partner_type_name']}}</td>
                            <td>
                                <!--<a href="{{env('ASOGES_URL')}}/users/view/{{$post['id']}}" class="btn btn-success">Ver</a>-->
                                <a href="{{env('ASOGES_URL')}}/users/view/{{$post['user_id']}}" title="Ver usuario">
                                    <img alt="imagen html de ejemplo" src="/storage/ver.png" width="58" height="35" />
                                </a>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="{{env('ASOGES_URL')}}/partners/view/{{$post['id']}}">Ver socio</a>
                                        <a class="dropdown-item" href="{{env('ASOGES_URL')}}/partners/edit/{{$post['id']}}">Editar socio</a>
                                        <a class="dropdown-item" href="{{env('ASOGES_URL')}}/partners/delete/{{$post['id']}}">Borrar socio</a>

                                        <a class="dropdown-item" href="{{env('ASOGES_URL')}}/partners/view/{{$post['id']}}" disabled>Configurar usuario</a>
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
