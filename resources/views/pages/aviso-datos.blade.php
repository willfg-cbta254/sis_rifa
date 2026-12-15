<x-layouts::public :title="__('Manejo de Datos')">
    <div class="mx-auto max-w-3xl py-6">
        <flux:card>
            <flux:heading size="2xl">Aviso de Uso de Datos</flux:heading>

            <flux:callout variant="info" icon="building-library" class="mt-4">
                <flux:callout.text class="space-y-2 text-justify">
                    En <span class="font-bold">Rifas Entre Amigos “La Cuarta Rifa”</span>, tratamos tus datos personales con el máximo cuidado y de conformidad con la legislación aplicable. A continuación, detallamos el uso específico de la información que nos proporcionas.
                </flux:callout.text>
            </flux:callout>

            <div class="mt-6 space-y-4">
                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Finalidades del tratamiento</h3>
                <span class="text-justify">
                    Los datos personales que rifas entre amigos “la cuarta rifa” obtiene por parte de sus usuarios, clientes, proveedores y/o cualquier persona relacionada con sus actividades,
                    se encuentran mencionados en la siguiente clasificación:
                </span>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li><strong>Procesamiento de transacciones:</strong> Para manejar pagos, depósitos y validación de comprobantes.</li>
                    <li><strong>Atención al cliente:</strong> Para responder tus consultas, proporcionar soporte y resolver incidencias.</li>
                    <li><strong>Gestión de sorteos:</strong> Para asignar boletos, determinar ganadores y distribuir premios.</li>
                    <li><strong>Mejora de servicios:</strong> Para análisis estadísticos y mejora de la experiencia de usuario.</li>
                </ul>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Destinatarios de los datos</h3>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li>Procesadores de pago y entidades financieras para transacciones.</li>
                    <li>Autoridades competentes cuando así lo requiera la ley.</li>
                    <li>Proveedores de servicios tecnológicos que operan bajo acuerdos de confidencialidad.</li>
                </ul>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Transferencias internacionales</h3>
                <p class="mb-4 text-zinc-600 dark:text-zinc-400">
                    Tus datos se procesan dentro de México. No realizamos transferencias internacionales de datos personales sin las debidas protecciones legales.
                </p>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Conservación de datos</h3>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li>Datos de transacciones: 5 años (para cumplimiento fiscal y legal)</li>
                    <li>Historial de boletos: Mientras esté activo tu account o 2 años después de la última actividad.</li>
                    <li>Datos de contacto: Hasta que solicites su eliminación o te desuscribas.</li>
                </ul>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Seguridad</h3>
                <p class="mb-4 text-zinc-600 dark:text-zinc-400">
                    Implementamos medidas técnicas y organizativas adecuadas para proteger tus datos contra pérdida, uso indebido, acceso no autorizado, divulgación, alteración o destrucción.
                </p>
            </div>

            <div class="mt-8 border-t border-zinc-200 pt-8 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Última actualización: Noviembre 2026
                </p>
            </div>
        </flux:card>
    </div>
</x-layouts::public>
