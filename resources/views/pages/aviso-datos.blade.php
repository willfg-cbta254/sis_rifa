@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-12">

    <div class="bg-white dark:bg-stone-950 rounded-2xl p-8 shadow-sm mx-auto max-w-md">

        <flux:card>
            <flux:heading size="2xl">Aviso de Uso de Datos</flux:heading>

            <flux:callout variant="info" icon="building-library">
                <flux:callout.text>
                    En Lotería Pérez, tratamos tus datos personales con el máximo cuidado y de conformidad con la legislación aplicable. A continuación, detallamos el uso específico de la información que nos proporcionas.
                </flux:callout.text>
            </flux:callout>

            <div class="mt-6 space-y-4">

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Finalidades del tratamiento</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li><strong>Procesamiento de transacciones:</strong> Para manejar pagos, depósitos y validación de comprobantes.</li>
                    <li><strong>Atención al cliente:</strong> Para responder tus consultas, proporcionar soporte y resolver incidencias.</li>
                    <li><strong>Gestión de sorteos:</strong> Para asignar boletos, determinar ganadores y distribuir premios.</li>
                    <li><strong>Mejora de servicios:</strong> Para análisis estadísticos y mejora de la experiencia de usuario.</li>
                </ul>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Destinatarios de los datos</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li>Procesadores de pago y entidades financieras para transacciones.</li>
                    <li>Autoridades competentes cuando así lo requiera la ley.</li>
                    <li>Proveedores de servicios tecnológicos que operan bajo acuerdos de confidencialidad.</li>
                </ul>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Transferencias internacionales</h3>
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">
                    Tus datos se procesan dentro de México. No realizamos transferencias internacionales de datos personales sin las debidas protecciones legales.
                </p>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Conservación de datos</h3>
                <ul class="list-disc pl-5 text-zinc-600 dark:text-zinc-400 space-y-1">
                    <li>Datos de transacciones: 5 años (para cumplimiento fiscal y legal)</li>
                    <li>Historial de boletos: Mientras esté activo tu account o 2 años después de la última actividad.</li>
                    <li>Datos de contacto: Hasta que solicites su eliminación o te desuscribas.</li>
                </ul>

                <h3 class="text-zinc-700 dark:text-zinc-300 font-medium mb-3">Seguridad</h3>
                <p class="text-zinc-600 dark:text-zinc-400 mb-4">
                    Implementamos medidas técnicas y organizativas adecuadas para proteger tus datos contra pérdida, uso indebido, acceso no autorizado, divulgación, alteración o destrucción.
                </p>

            </div>

            <div class="mt-8 pt-8 border-t border-zinc-200 dark:border-zinc-700">

                <p class="text-zinc-500 dark:text-zinc-400 text-sm">
                    Última actualización: Noviembre 2026
                </p>

            </div>
        </flux:card>

    </div>

</div>
