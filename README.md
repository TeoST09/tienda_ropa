# Tienda de ropa

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white)
![Inertia.js](https://img.shields.io/badge/Inertia.js-3-9553E9?style=for-the-badge&logo=inertia&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite%2B-1.4-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Mysql](https://img.shields.io/badge/Mysql-Database-003B57?style=for-the-badge&logo=mysql&logoColor=white)

Aplicación web de comercio electrónico para una tienda de ropa. Los clientes pueden explorar el catálogo de prendas, añadirlas al carrito y realizar pedidos. Desde el panel de administración se gestionan el catálogo, las existencias, los usuarios y el estado de los pedidos.

Proyecto de práctica que retoma y amplía [TeoST09/Backend](https://github.com/TeoST09/Backend) (StarMax), una tienda de venta de cuentas de streaming desarrollada en PHP como trabajo práctico del curso Máster en PHP. Aquí el proyecto se migra a Laravel y se adapta a un comercio de ropa, incorporando nuevas funcionalidades y manteniendo la base de datos.

## Secciones

- [Funcionalidades](#funcionalidades)
- [Tecnologías](#tecnologías)
- [Requisitos](#requisitos)
- [Puesta en marcha](#puesta-en-marcha)
  - [Configurar MySQL](#configurar-mysql)
  - [Instalar y ejecutar](#instalar-y-ejecutar)
- [Capturas de pantalla](#capturas-de-pantalla)
- [Desarrollador por](#desarrollador-por)
- [Licencia](#licencia)

## Funcionalidades

- **Catálogo de ropa:** consulta las prendas disponibles y sus detalles sin iniciar sesión.
- **Autenticación:** registro e inicio de sesión con correo y contraseña, verificación del correo y acceso con Google.
- **Carrito y compras:** agrega o quita unidades y confirma el pedido; al comprar, se valida la disponibilidad y se actualiza el stock.
- **Pedidos:** cada cliente puede consultar su historial y ver el detalle de sus compras.
- **Panel de administración:** muestra un resumen del catálogo y los pedidos recientes; permite gestionar productos, categorías, tallas, colores, usuarios y pedidos.
- **Búsqueda y filtros:** permite buscar en varios listados de administración y filtrar productos por nombre, stock, talla y color.
- **Paginación:** divide el catálogo, los pedidos y los listados administrativos en páginas para facilitar su consulta.
- **Notificaciones:** muestra avisos en pantalla sobre el resultado de acciones, como guardar o eliminar registros.
- **Preferencias de cuenta:** permite actualizar el perfil y la contraseña, y elegir el tema claro, oscuro o del sistema.

## Tecnologías

- PHP y Laravel como marco de trabajo.
- Vue 3, TypeScript e Inertia.js para las páginas.
- Tailwind CSS para los estilos.
- MySQL como base de datos.
- Vite Plus para el desarrollo y la compilación del frontend.

## Requisitos

- PHP 8.3 o superior, con PDO MySQL habilitado.
- Composer.
- Un servidor MySQL.
- Node.js 22 o superior y npm.

## Puesta en marcha

Clona el repositorio y entra en la carpeta:

```bash
git clone https://github.com/TeoST09/tienda_ropa.git
cd tienda_ropa
```

### Configurar MySQL

Crea una base de datos vacía:

```bash
mysql -u root -p -e "CREATE DATABASE tienda_ropa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Copia `.env.example` a `.env` y configura la conexión:

```bash
cp .env.example .env
```

En Windows PowerShell, usa `Copy-Item .env.example .env`. Después, deja las variables de MySQL en `.env` así:

```env
//Localmente

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_ropa
DB_USERNAME=root
DB_PASSWORD=tu_password
```

Reemplaza `DB_USERNAME` y `DB_PASSWORD` por las credenciales de tu instalación de MySQL.

### Instalar y ejecutar

```bash
composer setup
```

Este comando instala las dependencias de PHP y JavaScript, genera la clave de Laravel, ejecuta las migraciones y compila el frontend. La base de datos debe existir y `.env` debe tener la conexión configurada antes de ejecutarlo.

Para cargar los catálogos y datos de prueba en desarrollo:

```bash
php artisan db:seed
```

El seeder crea la cuenta administradora `admin@admin.com`. Es una cuenta de prueba para uso local; cambia su contraseña y no la uses en una instalación pública. La contraseña de prueba no se incluye aquí porque es predecible.

En una terminal inicia Laravel y, en otra, el servidor de desarrollo del frontend:

```bash
php artisan serve
```

```bash
npm run dev
```

Abre la dirección que indique `php artisan serve` (normalmente `http://127.0.0.1:8000`).

El acceso con Google es opcional. Para habilitarlo, configura `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` y `GOOGLE_REDIRECT_URI` en `.env`; la URL de retorno predeterminada es `http://localhost:8000/auth/google/callback`.

## Capturas de pantalla

### Catálogo de productos

![Catálogo de productos](preview/1.png)

### Panel de administración

![Resumen del panel de administración](preview/admin.png)

### Gestión de pedidos

![Listado de pedidos en el panel de administración](preview/admin2.png)

# Desarrollador por:

TeoST 

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](LICENSE).
