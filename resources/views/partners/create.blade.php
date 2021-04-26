@extends("layouts.plantilla")
@section("cabecera")
@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>ALTA SOCIOS {{$_SESSION["token"]}}</h4></div>
    <form>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="txtname">Nombre</label>
                <input type="email" class="form-control" id="txtname" name="txtname" placeholder="Nombre" required>
            </div>
            <div class="form-group col-md-6">
                <label for="txtsurname">Apellidos</label>
                <input type="password" class="form-control" id="txtsurname" name="txtsurname" placeholder="Apellidos" required> 
            </div>
            <div class="form-group col-md-6">
                <label for="txtemail">Email</label>
                <input type="email" class="form-control" id="txtemail" placeholder="Correo electrónico" required>
            </div>
            <div class="form-group col-md-6">
                <label for="inputPassword4">Repetir email</label>
                <input type="email" class="form-control" id="bloquear" placeholder="Correo electrónico" required>
            </div>
        </div>
        <div class="form-group">
            <label for="inputAddress">Dirección</label>
            <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St" required>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputCity">Municipio</label>
                <input type="text" class="form-control" id="inputCity" required>
            </div>
            <div class="form-group col-md-4">
                <label for="inputState">Provincia</label>
                <select id="inputState" class="form-control" required>
                    <option selected>Elegir...</option>
                    <?php
                    $provincias = array('&Aacute;lava',
                        'Albacete',
                        'Alicante/Alacant',
                        'Almer&iacute;a',
                        'Asturias',
                        '&Aacute;vila',
                        'Badajoz',
                        'Barcelona',
                        'Burgos',
                        'C&aacute;ceres',
                        'C&aacute;diz',
                        'Cantabria',
                        'Castell&oacute;n/Castell&oacute;',
                        'Ceuta',
                        'Ciudad Real',
                        'C&oacute;rdoba',
                        'Cuenca',
                        'Girona',
                        'Las Palmas',
                        'Granada',
                        'Guadalajara',
                        'Guip&uacute;zcoa',
                        'Huelva',
                        'Huesca',
                        'Illes Balears',
                        'Ja&eacute;n',
                        'A Coru&ntilde;a',
                        'La Rioja',
                        'Le&oacute;n',
                        'Lleida',
                        'Lugo',
                        'Madrid',
                        'M&aacute;laga',
                        'Melilla',
                        'Murcia',
                        'Navarra',
                        'Ourense',
                        'Palencia',
                        'Pontevedra',
                        'Salamanca',
                        'Segovia',
                        'Sevilla',
                        'Soria',
                        'Tarragona',
                        'Santa Cruz de Tenerife',
                        'Teruel',
                        'Toledo',
                        'Valencia/Val&eacute;ncia',
                        'Valladolid',
                        'Vizcaya',
                        'Zamora',
                        'Zaragoza'
                    );
                    $array_num = count($provincias);
                    ?>
                    @for($i = 0; $i < $array_num; ++$i)
                    <option>{{$provincias[$i]}}</option>
                    @endfor
                </select>
            </div>
            <div class="form-group col-md-2">
                <label for="inputZip">CP</label>
                <input type="text" class="form-control" id="inputZip">
            </div>
        </div>
        <div class="form-group">
            <label for="customFile">Importar imagen del socio</label>
            <div class="custom-file">
                
                <input type="file" class="custom-file-input" id="customFile">
                <label class="custom-file-label" for="customFile"></label>
            </div>
        </div>
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="gridCheck">
                <label class="form-check-label" for="gridCheck">
                    Enviar proceso de configuración de usuario por correo electrónico al nuevo socio.
                </label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Crear socio</button>
    </form>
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
