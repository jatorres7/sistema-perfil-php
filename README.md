# Sistema de Perfil de Usuario con PHP y MySQL

## Descripción

Este proyecto consiste en un sistema web básico desarrollado con PHP y MySQL que permite:

- Registro de usuarios
- Inicio de sesión
- Manejo de sesiones
- Acceso a una zona privada
- Actualización de datos del perfil
- Cambio seguro de contraseña
- Cierre de sesión

## Tecnologías utilizadas

- PHP
- MySQL
- XAMPP
- HTML
- phpMyAdmin

## Requisitos

- XAMPP
- Apache
- MySQL
- Navegador web
- Visual Studio Code

## Instalación

1. Copiar la carpeta `sistema_perfil` dentro de:

C:\xampp\htdocs

2. Iniciar Apache y MySQL desde XAMPP.

3. Crear la base de datos:

sistema_perfil

4. Crear la tabla `usuarios`.

5. Abrir en el navegador:

http://localhost/sistema_perfil

## Seguridad aplicada

- Uso de `password_hash()` para almacenar contraseñas.
- Uso de `password_verify()` para validar contraseñas.
- Validación básica de formularios.
- Verificación de sesión activa en páginas privadas.

## Autor

Jose Torres