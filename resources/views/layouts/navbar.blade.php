<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">asoGES </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/">Inicio</a>
                </li>
                @if($_SESSION["current_rol_id"]==2)
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Socios
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{env('APP_URL')}}/partners/create">Crear</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/partners">Consultar socios<kbd id="countpartners"></kbd></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/users">Consultar usuarios<kbd id="countpartners"></kbd></a></li>

                    </ul>
                </li>

                @endif
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Actas
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{env('NAVBAR_LINK_CHARTERS')}}/create">Crear</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/charters">Registro<kbd></kbd></a></li>
                    </ul>
                </li>
                @if($_SESSION["current_uid"]=="2")
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Órdenes
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{env('ASOGES_URL')}}primaryOrders">Primary orders<kbd id="countorders"></kbd></a></li>
                    </ul>
                </li>
                @endif
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Docs
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{env('NAVBAR_LINK_CHARTERS')}}">Actas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{env('NAVBAR_LINK_CHARTERS')}}/create">Subir</a></li>
                        <li><a class="dropdown-item" href="{{env('NAVBAR_LINK_ACTAS')}}">Registro<kbd></kbd></a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{env('NAVBAR_LINK_NOTICIAS')}}">Noticias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="/support">Soporte</a>
                </li>
                <li class="nav-item">
                <li class='nav-item dropdown'>
                    <a class='nav-link dropdown-toggle' href='#' id='navbarDropdown' role='button' data-bs-toggle='dropdown' aria-expanded='false'>
                        Mi Perfil
                    </a>
                    <ul class='dropdown-menu' aria-labelledby='navbarDropdown'>
                        <li><a class='dropdown-item' href='{{env('NAVBAR_LINK_MIPERFIL')}}'>Editar perfil</a></li>
                        <li><a class='dropdown-item' href='{{env('ASOGES_URL')}}/profile/resetPassword'>Cambiar contraseña</a></li>
                        <li><hr class='dropdown-divider'></li>
                        <li><a class='dropdown-item' href='{{env('NAVBAR_LINK_MIPERFIL_CONFIG')}}'>Configuración</a></li>
                        <li><hr class='dropdown-divider'></li>
                        <li><a class='dropdown-item' href='http://nubezar.corp:8000/logout/'>Cerrar sesión</a></li>
                    </ul>
                </li>
                </li>
            </ul>
            <label><b>{{$_SESSION["current_association_name"]}}</b></label>
            <button type="button" class="btn btn-primary">
                @ {{$_SESSION["current_username"]}} <a href="#" onclick=""><span class="badge bg-secondary"><div id="recargado"></div></span></a>
                <span class="visually-hidden"></span>
            </button>
            <form class="d-flex" action="http://nubezar.corp:8000/buscar" method="get">
                <input class="form-control me-2" id="txtsearch" type="search" placeholder="Término a buscar" aria-label="Término a buscar" name="termino">
                <button class="btn btn-outline-success" type="submit">Buscar</button>
            </form>
            <script>
                window.addEventListener("load", function () {
                    document.getElementById("txtsearch").addEventListener("keyup", function () {
                        console.logdocument.getElemetById("txtsearch").value
                        )
                    })
                })
            </script>
        </div>
    </div>
</nav>