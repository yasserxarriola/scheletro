@extends('layouts.app')

@section('title', 'SCHELETRO')

@section('content')

<!-- HERO -->
<section class="vh-100 d-flex align-items-center">
    <div>
        <h1 class="display-1 fw-bold text-uppercase">SCHELETRO</h1>

        <p class="mt-4 col-md-6 text-muted">
            Ropa nacida del ruido, la calle y lo que no encaja.
            No es moda. Es residuo cultural.
        </p>

        <div class="mt-5">
            <a href="#drop" class="btn btn-scheletro me-3">Ver Drop</a>
            <a href="#fractura" class="btn btn-outline-light">Manifiesto</a>
        </div>
    </div>
</section>

<!-- FRACTURA -->
<section id="fractura" class="py-5 my-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="text-uppercase mb-4">Fractura</h2>

            <p>
                SCHELETRO no busca aprobación.
                Nace de lo que incomoda, de lo que se rompe,
                de lo que no fue diseñado para gustar.
            </p>

            <p class="text-muted">
                Vestir SCHELETRO es aceptar el ruido interno.
            </p>
        </div>
    </div>
</section>

<!-- DROP -->
<section id="drop" class="py-5 my-5">
    <h2 class="text-uppercase mb-5">Drop Actual</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-dark p-4">
                <h5 class="text-uppercase">Oversize Tee</h5>
                <p class="text-muted">Drop limitado</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-dark p-4">
                <h5 class="text-uppercase">Gorra Negra</h5>
                <p class="text-muted">Próximamente</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-dark p-4">
                <h5 class="text-uppercase">Hoodie</h5>
                <p class="text-muted">No anunciado</p>
            </div>
        </div>
    </div>
</section>

<!-- RUIDO / SECCIÓN EXPERIMENTAL -->
<section class="py-5 my-5">
    <div class="row">
        <div class="col-md-6">
            <p class="opacity-50">
                Nada aquí está terminado.
                Nada aquí es definitivo.
            </p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-5 mt-5 text-muted">
    <small>© {{ date('Y') }} SCHELETRO — Underground wear</small>
</footer>

@endsection
