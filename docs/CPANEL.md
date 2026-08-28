# Despliegue en cPanel

## Requisitos

- PHP 8.1 o 8.2 con `mysqli`, `mbstring`, `curl`, `zip`, `gd` e `intl`.
- MySQL 8 o MariaDB 10.5+.
- Certificado SSL activo.
- WordPress 6.5 o superior.

## Instalación recomendada

1. En cPanel crea el dominio o subdominio y activa **AutoSSL**.
2. Crea una base de datos y un usuario con todos los privilegios sobre esa base.
3. Instala WordPress desde WordPress Toolkit/Softaculous o carga una copia oficial.
4. En WordPress abre `Plugins > Añadir plugin > Subir plugin` e instala `lazotech-core.zip`.
5. Abre `Apariencia > Temas > Añadir tema > Subir tema` e instala `lazotech.zip`.
6. Activa el plugin y después el tema.
7. Ve a `LazoTech > Configuración`; guarda contactos reales y crea el contenido inicial.
8. Configura `Ajustes > Enlaces permanentes > Nombre de la entrada`.
9. Comprueba formulario, correo, HTTPS y versión móvil.

## Correo

WordPress usa `wp_mail()`. En hosting compartido conviene configurar un buzón del dominio y un plugin SMTP reconocido usando credenciales almacenadas en WordPress, nunca en Git.

## Producción segura

Añade al `wp-config.php`, antes de `/* That's all */`:

```php
define( 'DISALLOW_FILE_EDIT', true );
define( 'FORCE_SSL_ADMIN', true );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
```

Genera salts únicos desde `https://api.wordpress.org/secret-key/1.1/salt/`. Mantén backups diarios de base de datos y semanales de archivos, protegidos fuera del `public_html`.

## Actualizaciones

Los datos viven en la base de datos. Para actualizar diseño o lógica, instala una nueva versión del ZIP o despliega el contenido de `wp-content/themes/lazotech` y `wp-content/plugins/lazotech-core`.

