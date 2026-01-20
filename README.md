# Urdicor - Pastelería Artesanal 🍰

Este proyecto es una plataforma web profesional para **Urdicor**, una pastelería artesanal ubicada en Córdoba, Argentina. Desarrollado con **Laravel 11**, el sitio ofrece una experiencia premium centrada en la visualización de productos y la gestión de pedidos personalizados.

## 🚀 Características Principales

-   **Branding Personalizado:** Integración total de la marca Urdicor, incluyendo logos, favicons y una paleta de colores coherente.
-   **Galería Interactiva:** Un carrusel de imágenes infinito y bidireccional con efectos de "glassmorphism" y soporte táctil/arrastre.
-   **Catálogo de Productos:** Sistema dinámico con filtrado por categorías y paginación estética personalizada.
-   **Agenda de Pedidos:** Formulario interactivo con validación de disponibilidad en tiempo real mediante AJAX.
-   **Diseño PWA-Ready:** Estructura preparada para convertirse en una Progressive Web App.
-   **Responsive Design:** Optimización completa para dispositivos móviles, tablets y escritorio.
-   **Integración Social:** Enlaces directos a Instagram, Facebook y automatización de mensajes de WhatsApp.

## 🛠️ Tecnologías Utilizadas

-   **Backend:** PHP 8.2+ / Laravel 11
-   **Frontend:** Blade Templates, CSS3 (Vanilla), JavaScript (ES6+)
-   **Iconografía:** Font Awesome 6
-   **Base de Datos:** MySQL / SQLite (configurable)

## 📦 Instalación y Configuración

1.  **Clonar el repositorio:**
    ```bash
    git clone https://github.com/tu-usuario/urdicor-pasteleria.git
    cd urdicor-pasteleria
    ```

2.  **Instalar dependencias:**
    ```bash
    composer install
    npm install && npm run dev
    ```

3.  **Configurar el entorno:**
    -   Copia el archivo `.env.example` a `.env`
    -   Configura tus credenciales de base de datos.
    -   Genera la clave de aplicación: `php artisan key:generate`

4.  **Migraciones y Datos:**
    ```bash
    php artisan migrate --seed
    ```

5.  **Iniciar servidor:**
    ```bash
    php artisan serve
    ```

---
*Este proyecto fue desarrollado como parte de un portafolio profesional para demostrar habilidades en desarrollo Full Stack con Laravel.*
