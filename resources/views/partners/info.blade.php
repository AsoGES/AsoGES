@extends("layouts.plantilla")
@section("cabecera")
@endsection

@section("infoGeneral")
<div class="contenido">
    <div class="subtitulos"><h4>CONSULTAR SOCIO</h4></div>
    <table class="tablafoto">
        <tr>
            <td><img src="http://nubezar.corp/APIRest/img/avatar.png" alt="" width="200px" height="200px"/></td>
        </tr>
    </table>
    <form >
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputEmail4">Nombre</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputEmail4" placeholder="Email" value="{{$data['name']}}" >
                @else
                <input type="text" class="form-control" id="inputEmail4" placeholder="Email" value="{{$data['name']}}" disabled>
                @endif
            </div>
            <div class="form-group col-md-6">
                <label for="inputPassword4">Apellidos</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['surname']}}" >
                @else
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['surname']}}" disabled>
                @endif
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputinputState">Tipo de documento</label>
                @if(isset($_GET["mod"]))
                <select id="inputState" class="form-control" >
                    <option selected>{{$data["doc_type_name"]}}</option>
                    <option >NIE</option>
                    <option >DNI</option>
                </select>
                @else
                <select id="inputState" class="form-control" disabled>
                    <option selected>{{$data["doc_type_name"]}}</option>
                    <option >NIE</option>
                </select>
                @endif
                
            </div>
            <div class="form-group col-md-6">
                <label for="inputPassword4">Documento</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['document']}}" >
                @else
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['document']}}"disabled>
                @endif
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputEmail4">Email</label>
                @if(isset($_GET["mod"]))
                <input type="email" class="form-control" id="inputEmail4" placeholder="Email" value="{{$data['email']}}" >
                @else
                <input type="email" class="form-control" id="inputEmail4" placeholder="Email" value="{{$data['email']}}" disabled>
                @endif
            </div>
            <div class="form-group col-md-6">
                <label for="inputPassword4">Teléfono</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['phone']}}" >
                @else
                <input type="text" class="form-control" id="inputPassword4" placeholder="Password" value="{{$data['phone']}}" disabled>
                @endif
            </div>
        </div>
        <div class="form-group">
            <label for="inputAddress2">Dirección</label>
            @if(isset($_GET["mod"]))
            <input type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor" value="{{$data['address']}}" >
            @else
            <input type="text" class="form-control" id="inputAddress2" placeholder="Apartment, studio, or floor" value="{{$data['address']}}" disabled>
            @endif
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="inputCity">Municipio</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputCity" value="{{$data['city']}}" >
                @else
                <input type="text" class="form-control" id="inputCity" value="{{$data['city']}}" disabled>
                @endif
            </div>
            <div class="form-group col-md-4">
                <label for="inputState">Provincia</label>
                @if(isset($_GET["mod"]))
                <select id="inputState" class="form-control" >
                    <option selected>{{$data["state"]}}</option>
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
                @else
                <select id="inputState" class="form-control" disabled>
                    <option selected>{{$data["state"]}}</option>
                    <option>A Coruña</option>
                    <option>Álava</option>
                </select>
                @endif
            </div>
            <div class="form-group col-md-2">
                <label for="inputZip">CP</label>
                @if(isset($_GET["mod"]))
                <input type="text" class="form-control" id="inputZip" value="{{$data["name"]}}" >
                @else
                <input type="text" class="form-control" id="inputZip" value="{{$data["name"]}}" disabled>
                @endif
            </div>
        </div>
        @if(isset($_GET["mod"]))
        <button type="clear" class="btn btn-primary" name=""> Restablecer</button>
        <button type="submit" class="btn btn-primary" name="save"> Guardar cambios</button>
        @else
        <button type="submit" class="btn btn-primary" name="mod"> Modificar datos</button>
        @endif
        
    </form>
    <hr style="border:15px; border-color:grey;">
    <div class="">
        <div class="subtitulos"><h5>CONFIGURACIÓN DEL USUARIO</h5></div>
        <div class="form-row">
            <form>
                <div class="form-group col-md-12">
                    <label for="inputEmail4">Usuario</label>
                    <input type="email" class="form-control" id="inputEmail4" placeholder="Email" value="{{$data['username']}}" readonly>
                </div>
                <div><p>Restablecer Contraseña</p></div>
                <button type="submit" class="btn btn-primary">Restablecer</button>
            </form>
        </div>
        <hr style="border:15px; border-color:grey;">
        <div class="user_stadistics">
            <div class="subtitulos"><h5>PARTNER STADISTICS</h5></div>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th scope="col">KPI</th>
                        <th scope="col">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Documentos:</th>
                        <td>[Sin información]</td>
                    </tr>
                    <tr>
                        <th scope="row">Notificaciones:</th>
                        <td>[Sin información]</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @endsection

    @section("pie")
    @endsection

