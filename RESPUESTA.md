# RESPUESTAS

## Parte F

Spatie/laravel-permission cachea los permisos para mejorar el rendimiento del sistema y evitar consultas repetidas a la base de datos en cada petición. Esto hace que la aplicación sea más rápida y eficiente.

Si no se limpia la caché después de cambiar roles o permisos en producción, un usuario podría seguir teniendo acceso a funciones que ya fueron revocadas o, al contrario, no recibir permisos nuevos inmediatamente. Esto puede generar problemas de seguridad y de consistencia en la autorización del sistema.