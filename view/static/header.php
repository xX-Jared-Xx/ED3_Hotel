<!-- Cabecera Principal -->
 <header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?=$base?>/resources/imagenes/logoHotel67.png" alt="hola" class="logo-img rounded bg-white p-1" style="height: 55px; width: auto;">
            <h1 class="h4 mb-0 fw-bold text-light">Hotel GATEorade</h1>
        </div>
        <nav aria-label="Acceso de usuarios">
            <ul class="nav">
                <?php if(!is_logged()){ ?>
                <li class="nav-item"><a href="<?=$base?>/user/login" class="btn btn-sm btn-outline-warning ms-2"><i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión</a></li>
                <?php }else{ ?>
                <li class="nav-item"><a href="<?=$base?>/user/logout" class="btn btn-sm btn-outline-warning ms-2"><i class="fa-solid fa-right-from-bracket me-1"></i><?=e($_SESSION["userName"])?> | Logout</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>
