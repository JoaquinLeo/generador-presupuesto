# Generador de Presupuestos

![PHP](https://img.shields.io/badge/php-%3E%3D8.1-blue) 
![Laravel](https://img.shields.io/badge/laravel-10-red) 
![Bootstrap](https://img.shields.io/badge/bootstrap-5.2-informational) 
![MySQL](https://img.shields.io/badge/database-MySQL-lightgrey) 
![Vite](https://img.shields.io/badge/build-Vite-orange)

Aplicación web para la creación y gestión de presupuestos de mobiliario y superficies (mesadas, zócalos, frentes, etc.). Permite mantener un catálogo de materiales con precios en pesos o dólares, calcular automáticamente totales, convertir valores según el tipo de moneda y exportar presupuestos a PDF.

![Captura de la creación de presupuestos](./screenshot1.png)
![Captura del historial de presupuestos](./screenshot2.png)
![Captura del del PDF generado para el presupuesto](./screenshot3.png)

## 📋 Tabla de contenido

1. [Características](#características)
2. [Tecnologías utilizadas](#tecnologías-utilizadas)
3. [Arquitectura del sistema](#arquitectura-del-sistema)
4. [Instalación y ejecución local](#instalación-y-ejecución-local)
5. [Contribuir](#contribuir)
6. [Contacto](#contacto)
7. [Licencia](#licencia)

## Características

- CRUD completo de **materiales**, con nombre, precio, tipo de moneda y carga de imágenes.
- Catálogo público filtrable por tipo (nacionales / extranjeros) y navegación paginada.
- Gestión de la cotización del **dólar** para conversión automática.
- Formulario interactivo para generar presupuestos que incluye:
  - Mesadas con cálculo de metros cuadrados y precio.
  - Zócalos y frentes con cálculo de largo y costo.
  - Agregado de extras (bacha, perchero/peg, anafe, mano de obra en frentes).
  - Visualización en pesos y dólares en tiempo real.
- Cálculo detallado y actualización de precios según material seleccionado y valor del dólar.
- Almacenamiento de presupuestos con datos del cliente (nombre, teléfono, domicilio).
- Exportación de cada presupuesto a **PDF** mediante `barryvdh/laravel-dompdf`.
- Actualización y eliminación lógica de materiales (bandera `deleted`).
- Rutas RESTful para todos los recursos y vistas en Blade con Bootstrap 5.

## Tecnologías utilizadas

**Backend**

- PHP 8.1
- Laravel 10 (MVC, Eloquent, migraciones, validaciones)
- barryvdh/laravel-dompdf (generación de PDF)
- laravel/sanctum, laravel/ui (preparado para autenticación)

**Frontend**

- Blade templates
- Bootstrap 5
- JavaScript modular (ESM) con Vite
- Axios, @popperjs/core para interacciones dinámicas
- Sass para estilos

**Base de datos**

- MySQL (configurable en `.env`)
- Migraciones y seeders incluidos

**Herramientas de construcción**

- Vite + laravel-vite-plugin
- npm / composer

## Arquitectura del sistema

El sistema sigue el patrón MVC de Laravel. Los modelos representan entidades como `Material`, `Presupuesto`, `Mesada`, `Zocalo`, `Frente` y `Dolar`. Los controladores exponen rutas RESTful que gestionan la lógica de negocio y retornan vistas Blade.

La interfaz utiliza Bootstrap para el diseño y módulos JavaScript independientes para manejar formularios dinámicos y cálculos en el cliente. Vite compila los assets modernos (ESM, Sass) y los entrega con `@vite` en las plantillas.

El backend trabaja con una base de datos relacional; las migraciones definen la estructura y las relaciones entre presupuestos y sus componentes. La conversión de divisas se realiza mediante un registro de la tabla `dolares`.

## Instalación y ejecución local

1. **Clonar el repositorio**

   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd generadorPresupuesto
   ```

2. **Instalar dependencias de PHP**

   ```bash
   composer install
   ```

3. **Instalar dependencias de Node.js**

   ```bash
   npm install
   ```

4. **Configurar el entorno**

   - Copiar `.env.example` a `.env`.
   - Ajustar los valores de `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
   - Generar clave de aplicación:
     ```bash
     php artisan key:generate
     ```

5. **Migrar y sembrar la base de datos** (opcional)

   ```bash
   php artisan migrate --seed
   ```

6. **Crear enlace simbólico para el storage**

   ```bash
   php artisan storage:link
   ```

7. **Compilar assets y arrancar el servidor**

   ```bash
   npm run dev      # o npm run build para producción
   php artisan serve # por defecto en http://localhost:8000
   ```

   Alternativamente se puede utilizar cualquier servidor web (Apache/Nginx) apuntando al directorio `public`.

8. **Acceder a la aplicación** desde el navegador en la URL indicada y comenzar a gestionar materiales y presupuestos.

## Contribuir

Si deseas mejorar el proyecto puedes:

1. Forkear el repositorio.
2. Crear una rama (`feature/nombre-funcionalidad`).
3. Enviar un pull request describiendo los cambios.

También puedes abrir issues para reportar bugs o proponer mejoras.

## Contacto

- Autor: **Joaquin Leonel Roba**
- Email: [joaquinleo002@gmail.com](mailto:joaquinleo002@gmail.com)
- LinkedIn: https://www.linkedin.com/in/joaquin-leonel-roba-011206281
- GitHub: https://github.com/joaquinleo

> Estoy disponible para colaborar en proyectos similares y discutir oportunidades laborales.

## Licencia

Este proyecto está bajo la licencia **MIT**. Consulta el archivo [LICENSE](./LICENSE) para más detalles.
