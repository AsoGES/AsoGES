@extends("layouts.plantilla")
@section("cabecera")
@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>SOPORTE</h4></div>
    <form action="/support/create-ticket">

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputCity">Asunto</label>
                <input type="text" class="form-control" id="inputCity" >
            </div>
            <div class="form-group col-md-4">
                <label for="inputState">Tipo*</label>
                <select id="inputState" class="form-control" required>
                    <option selected>Elegir...</option>
                    <?php
                    if ($_SESSION["current_rol_id"] == "2") {
                        $tipos = array('CRM',
                            'Portal del Socio',
                            'Facturación'
                        );
                    }else{
                        $tipos = array('Portal del Socio');
                    }

                    $array_num = count($tipos);
                    ?>
                    @for($i = 0; $i < $array_num; ++$i)
                    <option>{{$tipos[$i]}}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="exampleFormControlTextarea1">Descripción de la incidencia*</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="gridCheck">
                <label class="form-check-label" for="gridCheck">
                    Enviarme una copia del ticket a mi correo electrónico.
                </label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Crear ticket</button>
    </form>
    Los campos marcados con (*) son obligatorios.
</div>

<script type="text/javascript">
    $(document).ready(function () {
        //Disable cut copy paste
        $('body').bind('cut copy paste', function (e) {
            e.preventDefault();
        });

        //Disable mouse right click
        $("body").on("contextmenu", function (e) {
            return false;
        });
    });
</script>
@endsection

@section("pie")
@endsection
