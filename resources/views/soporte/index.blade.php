@extends("layouts.plantilla")



@section("infoGeneral")
<div class="titulos"><h1>SOPORTE</h1></div>
<div class="container">
    <div class="alert alert-warning" role="alert">
        <h4 class="alert-heading">¿Tienes una incidencia?</h4>
        <p>Si tienes un problema con cualquiera de nuestros productos reportalo creando un nuevo ticket y te ayudaremos a solucionarlo.Si desea actualizar una peticion ya realizada utiliza el formulario de la derecha Comprobar estado de Ticket, solamente los usuarios registrados pueden abrir un nuevo ticket.</p>
        <hr>
        <p class="mb-0">Para abrir un nuevo ticket has click en el siguiente boton. <a href="/support/ticket/create" class="btn btn-danger">Abrir ticket de incidencia</a></p>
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
</div>
@endsection

@section("pie")
@endsection