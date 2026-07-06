<section class="relative min-h-screen overflow-hidden bg-slate-100 py-20">

    <!-- Fondo -->
    <div class="absolute inset-0">

        <div class="absolute -top-40 -left-32 h-96 w-96 rounded-full bg-green-300/30 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 h-[420px] w-[420px] rounded-full bg-emerald-400/20 blur-3xl"></div>

        <div class="absolute inset-0 bg-[url('<?= URL ?>/img/patron.svg')] opacity-5"></div>

    </div>

    <div class="relative z-10 mx-auto flex max-w-6xl items-center justify-center px-6">

        <div class="grid w-full overflow-hidden rounded-3xl bg-white shadow-2xl lg:grid-cols-2">

            <!-- Lado Izquierdo -->
            <div class="relative hidden bg-gradient-to-br from-green-700 via-green-600 to-emerald-500 p-12 text-white lg:flex lg:flex-col lg:justify-center">

                <img
                    src="<?= URL ?>/img/logo-blanco.png"
                    class="mb-10 w-52"
                    alt="REMSALUD">

                <h2 class="text-5xl font-black leading-tight">
                    Bienvenido
                </h2>

                <p class="mt-6 text-lg leading-8 text-green-100">

                    Accede al sistema integral de REMSALUD para administrar clientes, afiliaciones, servicios y toda la información desde un solo lugar.

                </p>

                <div class="mt-12 flex gap-6">

                    <div class="rounded-2xl bg-white/10 p-5 backdrop-blur">

                        <i data-lucide="shield-check" class="mb-3 h-9 w-9"></i>

                        <h4 class="font-bold">
                            Seguro
                        </h4>

                    </div>

                    <div class="rounded-2xl bg-white/10 p-5 backdrop-blur">

                        <i data-lucide="heart-pulse" class="mb-3 h-9 w-9"></i>

                        <h4 class="font-bold">
                            Salud
                        </h4>

                    </div>

                </div>

            </div>

            <!-- Login -->
            <div class="flex items-center justify-center p-10 lg:p-16">

                <div class="w-full max-w-md">

                    <div class="mb-10 text-center">

                        <img
                            src="<?= URL ?>/img/logo.png"
                            class="mx-auto mb-5 w-28">

                        <h1 class="text-4xl font-black text-slate-800">
                            Iniciar Sesión
                        </h1>

                        <p class="mt-2 text-slate-500">
                            Ingresa tus credenciales para continuar
                        </p>

                    </div>

                    <form action="<?= URL ?>/login/autenticar" method="POST">

                        <div class="mb-6">

                            <label class="mb-2 block font-semibold text-slate-700">

                                Correo electrónico

                            </label>

                            <div class="relative">

                                <i data-lucide="mail" class="absolute left-4 top-4 h-5 w-5 text-slate-400"></i>

                                <input
                                    type="email"
                                    name="correo"
                                    placeholder="correo@remsalud.com"
                                    class="w-full rounded-2xl border border-slate-300 py-4 pl-12 pr-4 transition focus:border-green-600 focus:outline-none">

                            </div>

                        </div>

                        <div class="mb-6">

                            <label class="mb-2 block font-semibold text-slate-700">

                                Contraseña

                            </label>

                            <div class="relative">

                                <i data-lucide="lock" class="absolute left-4 top-4 h-5 w-5 text-slate-400"></i>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="********"
                                    class="w-full rounded-2xl border border-slate-300 py-4 pl-12 pr-12 transition focus:border-green-600 focus:outline-none">

                                <button
                                    type="button"
                                    class="absolute right-4 top-4">

                                    <i data-lucide="eye" class="h-5 w-5 text-slate-500"></i>

                                </button>

                            </div>

                        </div>

                        <div class="mb-8 flex items-center justify-between">

                            <label class="flex items-center gap-2 text-sm">

                                <input
                                    type="checkbox"
                                    class="rounded border-slate-300 text-green-600">

                                Recordarme

                            </label>

                            <a
                                href="<?= URL ?>/login/recuperar"
                                class="font-semibold text-green-700 hover:underline">

                                ¿Olvidaste tu contraseña?

                            </a>

                        </div>

                        <button
                            class="w-full rounded-2xl bg-gradient-to-r from-green-600 to-emerald-500 py-4 font-bold text-white shadow-lg transition duration-300 hover:scale-[1.02] hover:shadow-xl">

                            <i data-lucide="log-in" class="mr-2 inline h-5 w-5"></i>

                            Ingresar

                        </button>

                    </form>

                    <div class="mt-10 border-t pt-6 text-center text-sm text-slate-500">

                        ¿Aún no tienes cuenta?

                        <a
                            href="<?= URL ?>/registro"
                            class="font-bold text-green-700 hover:underline">

                            Crear cuenta

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<script>
lucide.createIcons();
</script>