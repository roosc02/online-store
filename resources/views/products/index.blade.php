
@extends('layouts.app')

@section('title', 'Products - Online Store')

@section('header', 'List of Products')

@section('content')

    <!-- Formulario de inicio de sesión -->
    <div id="login-panel" class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h5 class="card-title text-center mb-4">
                        Iniciar sesión para consultar el catálogo
                    </h5>

                    <form id="login-form">

                        <div class="mb-3">
                            <label for="login-email" class="form-label">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="login-email"
                                class="form-control"
                                autocomplete="username"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="login-password" class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                id="login-password"
                                class="form-control"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Iniciar sesión
                        </button>

                    </form>

                    <div
                        id="login-message"
                        class="mt-3"
                        role="alert"
                        hidden
                    ></div>

                </div>
            </div>

        </div>

    </div>

    <!-- Catálogo de productos -->
    <section id="catalog-panel" hidden>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <p id="user-label" class="mb-0 text-muted"></p>

            <button
                type="button"
                id="logout-button"
                class="btn btn-outline-danger"
            >
                Cerrar sesión
            </button>

        </div>

        <div
            id="products-message"
            role="alert"
            hidden
        ></div>

        <div id="products-container" class="row g-4"></div>

    </section>

@endsection
