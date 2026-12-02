@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-12">

    <div class="bg-white dark:bg-stone-950 rounded-2xl p-8 shadow-sm mx-auto max-w-md">

        <flux:card>
            <flux:heading size="2xl">Aviso de Privacidad</flux:heading>

            <flux:callout variant="info" icon="building-library">
                <flux:callout.text>
                    En Lotería Pérez, nos comprometemos a proteger tu privacidad y tus datos personales. Esta página describe cómo recopilamos, usamos y compartimos la información que nos proporcionas cuando interactúas con nuestro sitio web y servicios.
                </flux:callout.text>
            </flux:callout>

            <div class="mt-6 space-y-4">

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Información que recopilamos</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li>Datos de contacto (nombre, dirección, teléfono, correo electrónico)</li>
                    <li>Información de pago y transacciones</li>
                    <li>Historial de compras y boletos seleccionados</li>
                    <li>Datos del dispositivo y uso de la aplicación</li>
                </ul>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Cómo utilizamos tu información</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li>Para procesar tus compras de boletos</li>
                    <li>Para enviar notificaciones sobre tus sorteos</li>
                    <li>Para mejorar nuestros servicios y experiencia de usuario</li>
                    <li>Para cumplir con requisitos legales y regulatorios</li>
                </ul>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Tus derechos</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li>Acceder a la información que tenemos sobre ti</li>
                    <li>Solicitar la corrección de datos inexactos</li>
                    <li>Solicitar la eliminación de tus datos personales</li>
                    <li>Oponerte al procesamiento de tus datos</li>
                </ul>

            </div>

            <div class="mt-8 pt-8 border-t border-zinc-200 dark:border-zinc-700">

                <p class="text-zinc-500 dark:text-zinc-400 text-sm">
                    Última actualización: Noviembre 2026
                </p>

            </div>
        </flux:card>

    </div>

</div>
