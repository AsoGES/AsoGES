@extends("layouts.plantilla")
@section("cabecera")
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
    <div class="subtitulos"><h4>SOPORTE {{$_SESSION["token"]}}</h4></div>

    <div class="alert alert-warning" role="alert">
        <h4 class="alert-heading">¿Tienes una incidencia?</h4>
        <p>Si tienes un problema con cualquiera de nuestros productos reportalo creando un nuevo ticket y te ayudaremos a solucionarlo.Si desea actualizar una peticion ya realizada utiliza el formulario de la derecha Comprobar estado de Ticket, solamente los usuarios registrados pueden abrir un nuevo ticket.</p>
        <hr>
        <p class="mb-0">Para abrir un nuevo ticket has click en el siguiente boton. <a href="/support/create" class="btn btn-danger">Abrir ticket de incidencia</a></p>
    </div>
    <div class="alert alert-secondary" role="alert">
        <h4 class="alert-heading">Consultar estado de un ticket.</h4>
        <p>Si ya ha abierto un ticket de su incidencia, puede consultar su estado o añadir información adicional a continuación.</p>
        <hr>
        <p class="mb-0">
        <form class="form-inline">
            <div class="form-group mb-2">
                <label for="staticEmail2" class="sr-only">Usuario</label>
                <input type="text" readonly class="form-control-plaintext" id="staticEmail2" value="{{"@".$_SESSION["current_username"]}}">
            </div>
            <div class="form-group mx-sm-3 mb-2">
                <label for="inputPassword2" class="sr-only">Nº de ticket</label>
                <input type="password" class="form-control" id="inputPassword2" placeholder="Nº de ticket">
            </div>
            <button type="submit" class="btn btn-primary mb-2">Consultar estado</button>
        </form>
        </p>
    </div>
    <div class="alert alert-secondary" role="alert">
        <h4 class="alert-heading">Histórico de tickets.</h4>
        <hr>
        <p class="mb-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col"></th>
                    <th scope="col"><input type="checkbox" value="" id="check-selected" onClick="toggle(this)"></th>
                    <th scope="col">#</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Fecha creación</th>
                    <th scope="col">Estado</th>
                    <th scope="col"> </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $post) 
                <tr>
                    <td></td>
                    <td><input class="form-check-input" type="checkbox" value="" id="check_selected_dynamic" name="check_selected_dynamic"></td>
                    <td>{{$post["id"]}}</td>
                    <td>{{$post["type_name"]}}</td>
                    <td>{{$post["created_at"]}}</td>
                    <td>{{$post["status"]}}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="">Ver ticket</a>
                                <a class="dropdown-item" href="">Reabrir ticket</a>
                                <a class="dropdown-item" href="" disabled>Añadir comentarios.</a>
                            </div>
                        </div>
                    </td> 
                </tr>
                @endforeach
            </tbody>
        </table>






        </p>
    </div>

</div>
@endsection

@section("pie")
@endsection