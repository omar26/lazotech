# LazoTech WordPress

Sitio corporativo administrable para **LazoTech**, preparado para WordPress 6.5+, PHP 8.1+ y hosting cPanel.

## Incluye

- Tema propio responsive `lazotech`.
- Plugin `lazotech-core` con proyectos, servicios, tecnologías y testimonios administrables.
- Página de opciones para identidad, métricas, contacto y redes sociales.
- Formulario de contacto protegido con nonce, honeypot, validación y limitación de frecuencia.
- SEO básico, datos estructurados, Open Graph y accesibilidad.
- Contenido inicial idempotente para montar la portada en minutos.
- Script de empaquetado y guía de instalación en cPanel.

## Desarrollo local

1. Instala WordPress localmente.
2. Copia `wp-content/themes/lazotech` a tus temas.
3. Copia `wp-content/plugins/lazotech-core` a tus plugins.
4. Activa primero **LazoTech Core** y luego el tema **LazoTech**.
5. En `Ajustes > Enlaces permanentes`, selecciona `Nombre de la entrada`.
6. Ve a `LazoTech > Configuración`, revisa los datos y pulsa `Crear contenido inicial`.

## Empaquetar para cPanel

```bash
bash scripts/build-release.sh
```

Se crean dos ZIP instalables en `dist/`: uno para el tema y otro para el plugin.

Consulta [docs/CPANEL.md](docs/CPANEL.md) para el despliegue completo.

## Seguridad

No guardes claves ni `wp-config.php` en Git. Usa HTTPS, contraseñas únicas, 2FA para administradores, copias de seguridad y actualizaciones automáticas de seguridad.

