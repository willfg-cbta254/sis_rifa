<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50">
        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 backdrop-blur dark:border-zinc-800/80 dark:bg-zinc-950/85">
                <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-rose-600 text-sm font-black tracking-tight text-white shadow-md shadow-red-600/25">LCR</span>
                        <span class="grid leading-tight">
                            <span class="text-base font-extrabold tracking-tight">La Cuarta Rifa</span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">Boletos en línea</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-1 text-sm font-semibold text-zinc-600 dark:text-zinc-300 lg:flex" aria-label="Navegación principal">
                        <a href="{{ route('home') }}#inicio" class="rounded-full px-3 py-2 transition hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white">Inicio</a>
                        <a href="{{ route('home') }}#premios" class="rounded-full px-3 py-2 transition hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white">Premios</a>
                        <a href="{{ route('home') }}#como-participar" class="rounded-full px-3 py-2 transition hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white">Cómo participar</a>
                        <a href="{{ route('home') }}#preguntas" class="rounded-full px-3 py-2 transition hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white">Preguntas</a>
                        <a href="{{ route('home') }}#contacto" class="rounded-full px-3 py-2 transition hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white">Contacto</a>
                    </nav>

                    <div class="flex items-center gap-2">
                        @can('access-admin')
                            <a href="{{ route('admin.raffles') }}" wire:navigate class="hidden rounded-full px-3 py-2 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white sm:inline-flex">
                                Panel
                            </a>
                        @endcan

                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="cursor-pointer rounded-full px-3 py-2 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white">
                                    Cerrar sesión
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full px-3 py-2 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white">
                                Ingresar
                            </a>
                        @endauth

                        <a href="{{ route('home') }}#boletos" class="hidden rounded-full bg-gradient-to-r from-red-600 to-rose-600 px-4 py-2 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:from-red-700 hover:to-rose-700 sm:inline-flex">
                            Comprar boletos
                        </a>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                {{ $slot }}
            </main>

            <footer class="border-t border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-950">
                <div class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[1.4fr_0.8fr_0.8fr] lg:px-8">
                    <div class="grid content-start gap-4">
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-rose-600 text-sm font-black tracking-tight text-white">LCR</span>
                            <div class="grid leading-tight">
                                <span class="text-base font-extrabold tracking-tight">La Cuarta Rifa</span>
                                <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">Boletos en línea</span>
                            </div>
                        </div>
                        <p class="max-w-md text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                            Elige tus números, realiza tu pago por transferencia y sube tu comprobante. Publicamos el número ganador en esta misma página.
                        </p>
                    </div>

                    <nav class="grid content-start gap-3 text-sm" aria-label="La rifa">
                        <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">La rifa</h2>
                        <a href="{{ route('home') }}#inicio" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Inicio</a>
                        <a href="{{ route('home') }}#premios" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Premios</a>
                        <a href="{{ route('home') }}#como-participar" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Cómo participar</a>
                        <a href="{{ route('home') }}#preguntas" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Preguntas frecuentes</a>
                    </nav>

                    <nav class="grid content-start gap-3 text-sm" aria-label="Legal">
                        <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">Legal</h2>
                        <a href="{{ route('aviso-privacidad') }}" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Aviso de privacidad</a>
                        <a href="{{ route('aviso-datos') }}" class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Manejo de datos</a>
                        @can('access-admin')
                            <a href="{{ route('admin.raffles') }}" wire:navigate class="font-medium text-zinc-600 transition hover:text-red-600 dark:text-zinc-300 dark:hover:text-red-400">Panel administrativo</a>
                        @endcan
                    </nav>
                </div>

                <div class="border-t border-zinc-200 dark:border-zinc-800">
                    <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-zinc-500 dark:text-zinc-400 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                        <p>&copy; {{ date('Y') }} La Cuarta Rifa. Todos los derechos reservados.</p>
                        <p>Los premios y el cumplimiento de cada sorteo son responsabilidad de quien lo organiza.</p>
                    </div>
                </div>
            </footer>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
