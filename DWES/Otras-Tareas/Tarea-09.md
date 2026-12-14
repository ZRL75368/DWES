## Tarea 9: [Tarea] 3. Puesta en marcha de PHP en tu máquina virtual

Documenta cómo se realiza la puesta en marcha de PHP en tu máquina virtual.

## Respuesta

1. Actualizar los paquetes:

```bash
sudo apt update
sudo apt upgrade -y
```

2. Instalar Apache y PHP:

```bash
sudo apt install -y apache2 php libapache2-mod-php
sudo systemctl enable --now apache2
php -v
```

3. Abrir http://localhost en la máquina virtual y comprobar la página de Apache.

4. Crear el archivo de prueba:

```bash
echo '<?php phpinfo();' | sudo tee /var/www/html/info.php
```

5. Entrar en http://localhost/info.php. Debe aparecer la información de PHP.

Conviene borrar info.php al terminar, porque muestra datos del servidor.
