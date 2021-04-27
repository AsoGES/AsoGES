<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Inicio - asoGES</title>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;600&display=swap" rel="stylesheet">
        <style>
            html, body {
                background-color: #aaa;
                background-image: url("storage/background.png");
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 99vh;
                margin: 0;
            }

            .full-height {
                height: 90vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
                -webkit-text-stroke: 2px black;
                color: transparent;
            }

            .title {
                font-size: 140px;
                -webkit-text-stroke: 4px black;
                color: transparent;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 25px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
                -webkit-text-stroke: 2px black;
                color: transparent;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
            .piedepagina{
                color: #636b6f;
                padding: 0 25px;
                font-size: 25px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                -webkit-text-stroke: 1.5px black;
                color: transparent;
                text-align:center;

            }
            .titulos{
                text-align: center;
                -webkit-text-stroke: 2px black;
                color: transparent;
            }
            table {
                width: 70%;
                border: 1px solid #000;
                 
            }
            th, td {
                width: 25%;
                text-align: left;
                vertical-align: top;
                border: 1px solid #000;
            }
            .error{
                text-align: center;
                color: black;
                text-decoration: underline overline;
                background-color: teal;
            }
        </style>
    </head>
    @yield("cabecera")
    <body>
        @if(isset($err))
            @if($err="002")
                <div class="error">
                    <img src="http://nubezar.corp/APIRest/img/alert.png" alt="" width="20px" height="15px" />
                    Es necesario iniciar sesión para acceder al contenido solicitado 
                    ¿Quieres iniciar sesión? Haz click <a href="{{env('NAVBAR_LINK_LOGIN')}}">aquí</a>.
                    <img src="http://nubezar.corp/APIRest/img/alert.png" alt="" width="20px" height="15px" />
                </div>
            @endif
        @endif
        <div class="flex-center position-ref full-height">
            <div class="content">
                <div class="title m-b-md">
                    asoGES
                </div>

                <div class="links">
                    @if(!isset($_SESSION["logged"]))
                        <?php $_SESSION["logged"]=0 ?>
                    @endif
                    @if($_SESSION["logged"]==true)
                    @if($_SESSION["current_rol_id"]==2)
                    <a href="/partners">Socios</a>
                    <a href="/users">Users</a>
                    @endif
                    <a href="/charters">Actas</a>
                    <a href="/documents">Documentos</a>
                    <a href="/billing">Cuotas</a>
                    <a href="/logout">Cerrar sesión</a>
                    <a href="/support">Soporte</a>
                    @else
                    <a href="/login">Iniciar sesión</a>
                    <a href="https://centrodeayuda.asoges.es">Soporte</a>
                    @endif
                </div>
            </div>
        </div>
        @yield("infoGeneral")
        @yield("pie")
        <div div class="piedepagina">
                @if(isset($_SESSION["current_association_name"]))
                <a>{{$_SESSION["current_association_name"]}}
                <br>AsoGES - Sistema de gestión de asociaciones </div>
                @else
                <a>AsoGES - Sistema de gestión de asociaciones 
                - Soluciones Informáticas NUBEZAR</a></div>
                @endif
                
    </body>
</html>
