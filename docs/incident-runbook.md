# Qué hacer cuando sale un aviso grave

1. Priorizar: gravedad del aviso, si el proyecto utiliza la parte afectada y si está en el catálogo KEV de CISA.
2. Actualizar: fusionar el pull request `security` de Dependabot o, si no ha llegado, `composer update` del paquete en una rama.
3. Desplegar desde `main` con el workflow Deploy y la aprobación del entorno `production`.
4. Rotar los secretos que se han podido leer: base de datos, tokens de servicios externos y tokens de GitHub.
5. Rotar la `APP_KEY`: la nueva en `APP_KEY` y la anterior en `APP_PREVIOUS_KEYS`.
6. Revisar los registros de acceso del servidor y de la aplicación desde la fecha del aviso.
7. Anotar la fecha, el aviso y lo que se ha hecho.
