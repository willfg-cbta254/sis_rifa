<x-layouts::public :title="__('Aviso de Privacidad')">
    <div class="mx-auto max-w-3xl py-6">
        <flux:card>
            <flux:heading size="2xl">Aviso de Privacidad</flux:heading>

            <flux:callout variant="info" icon="building-library" class="mt-4">
                <flux:callout.text>
                    En Lotería Pérez, nos comprometemos a proteger tu privacidad y tus datos personales. Esta página describe cómo recopilamos, usamos y compartimos la información que nos proporcionas cuando interactúas con nuestro sitio web y servicios.
                </flux:callout.text>
            </flux:callout>

            <div class="mt-6 space-y-4">
                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Información que recopilamos</h3>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li>Datos de contacto (nombre, dirección, teléfono, correo electrónico)</li>
                    <li>Información de pago y transacciones</li>
                    <li>Historial de compras y boletos seleccionados</li>
                    <li>Datos del dispositivo y uso de la aplicación</li>
                </ul>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Cómo utilizamos tu información</h3>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li>Para procesar tus compras de boletos</li>
                    <li>Para enviar notificaciones sobre tus sorteos</li>
                    <li>Para mejorar nuestros servicios y experiencia de usuario</li>
                    <li>Para cumplir con requisitos legales y regulatorios</li>
                </ul>

                <h3 class="mb-3 font-medium text-zinc-700 dark:text-zinc-300">Tus derechos</h3>
                <ul class="list-disc space-y-1 pl-5 text-zinc-600 dark:text-zinc-400">
                    <li>Acceder a la información que tenemos sobre ti</li>
                    <li>Solicitar la corrección de datos inexactos</li>
                    <li>Solicitar la eliminación de tus datos personales</li>
                    <li>Oponerte al procesamiento de tus datos</li>
                </ul>
            </div>

            <div class="mt-8 border-t border-zinc-200 pt-8 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Última actualización: Noviembre 2026
                </p>
            </div>
        </flux:card>
    </div>
</x-layouts::public>
