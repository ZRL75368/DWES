## Tarea 8: [Tarea] 2. Puesta en marcha de PHP en tu máquina local

Documenta cómo se realiza la puesta en marcha de PHP en tu máquina local.

## Respuesta

# 1. Qué se necesita

- Un servidor web (Apache) y el intérprete de PHP. XAMPP incluye ambos y además MariaDB.
- Un editor de código (Visual Studio Code).
- Un navegador.

# 2. Instalación de XAMPP (Windows)

1. Descargar XAMPP desde <https://www.apachefriends.org/es/>.
2. Ejecutar el instalador y marcar al menos Apache, MySQL, PHP y phpMyAdmin.
3. Instalar en `C:\xampp`, fuera de `Archivos de programa`, para evitar problemas de permisos.

# 3. Arrancar el servidor

1. Abrir el panel de control de XAMPP.
2. Pulsar **Start** en Apache (y en MySQL si se va a usar base de datos).
3. Abrir <http://localhost> y comprobar que aparece la página de XAMPP.

Si Apache no arranca, normalmente el puerto 80 está ocupado. Se puede cambiar en
`httpd.conf` (`Listen 8080`) y entrar en <http://localhost:8080>.

# 4. Comprobar que PHP funciona

Crear el archivo `C:\xampp\htdocs\dwes\info.php`:

```php
<?php
phpinfo();
```

Abrir <http://localhost/dwes/info.php>. Debe aparecer la tabla con la versión y la configuración de PHP.

# 5. Alternativa sin Apache

Con PHP instalado y en el PATH se puede usar su servidor integrado desde la carpeta del proyecto:

```bash
php -v
php -S localhost:8000
```

# 6. Capturas

[Insertar captura del panel de XAMPP con Apache arrancado]

[Insertar captura de info.php en el navegador]
