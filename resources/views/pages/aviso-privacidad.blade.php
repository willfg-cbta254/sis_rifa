<x-layouts::public :title="__('Aviso de Privacidad')">
    <div class="mx-auto max-w-3xl py-6">
        <flux:card>
            <flux:heading size="2xl">Aviso de Privacidad</flux:heading>

            <flux:callout variant="info" icon="building-library" class="mt-4">
                <flux:callout.text class="space-y-2 text-justify">
                    <flux:text class="whitespace-pre-line"><span class="font-bold">Rifas entre amigos “La Cuarta Rifa”</span> se compromete a cumplir con las bases de los sorteos y a hacer cumplir las reglas de los mismos.</flux:text>
                    <flux:text class="whitespace-pre-line">La información e imágenes publicadas en este sitio han sido proporcionadas por <span class="font-bold">Rifas Entre Amigos “La Cuarta Rifa”</span>; quien es responsable del sitio web, del contenido publicado, de los sorteos y del tratamiento de la información proporcionada o recabada en el mismo.</flux:text>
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
