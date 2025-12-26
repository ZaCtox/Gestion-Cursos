# Proyecto Web II - Aplicación E-commerce y Gestión de Cursos

Aplicación web desarrollada con CodeIgniter 4 que integra funcionalidades de e-commerce, gestión de cursos/capacitaciones y sistema de cuestionarios. El proyecto utiliza Docker para facilitar el despliegue y desarrollo.

## 🚀 Características

- **E-commerce**: Catálogo de productos, carrito de compras, proceso de pago
- **Gestión de Cursos**: Sistema de capacitaciones con cuestionarios asociados
- **Sistema de Usuarios**: Autenticación, registro y gestión de usuarios
- **Panel de Administración**: Dashboard para administradores
- **Cuestionarios**: Sistema de preguntas y respuestas para cursos/eventos
- **Docker**: Configuración completa con Nginx, PHP-FPM, MySQL y phpMyAdmin

## 📋 Requisitos

- Docker y Docker Compose instalados
- Git (opcional, para clonar el repositorio)

## 🛠️ Tecnologías Utilizadas

- **Backend**: CodeIgniter 4 (PHP 8.1+)
- **Base de Datos**: MySQL 8.0.29
- **Servidor Web**: Nginx
- **Containerización**: Docker y Docker Compose
- **Herramientas**: Composer, phpMyAdmin

## 📦 Instalación

### 1. Clonar el repositorio (si aplica)

```bash
git clone <url-del-repositorio>
cd "Proyecto Web II"
```

### 2. Configurar el archivo de entorno

Copia el archivo de ejemplo de configuración y ajústalo según tus necesidades:

```bash
cp www/env www/.env
```

Edita `www/.env` y configura las siguientes variables importantes:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/'

database.default.hostname = mysql
database.default.database = database
database.default.username = root
database.default.password = pass
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 3. Construir e iniciar los contenedores

```bash
docker-compose up -d --build
```

Este comando:
- Construye la imagen del contenedor PHP/Nginx
- Inicia MySQL, PHP-FPM con Nginx y phpMyAdmin
- Crea la red de Docker necesaria

### 4. Instalar dependencias de Composer

```bash
docker-compose exec www composer install --working-dir=/var/www/html
```

### 5. Verificar la instalación

Accede a la aplicación en tu navegador:

- **Aplicación web**: http://localhost
- **phpMyAdmin**: http://localhost:8080
  - Usuario: `root`
  - Contraseña: `pass`

## 🗄️ Base de Datos

La base de datos MySQL se inicia automáticamente con Docker Compose. Los datos se persisten en el directorio `mysql_lib/`.

### Acceso a phpMyAdmin

- URL: http://localhost:8080
- Usuario: `root`
- Contraseña: `pass`
- Host del servidor: `mysql`

## 🏗️ Estructura del Proyecto

```
Proyecto Web II/
├── docker-compose.yaml      # Configuración de servicios Docker
├── Dockerfile               # Imagen base PHP/Nginx
├── php-config/              # Configuraciones PHP y Nginx
├── mysql_lib/               # Datos persistentes de MySQL
├── www/                     # Aplicación CodeIgniter 4
│   ├── app/
│   │   ├── Controllers/     # Controladores de la aplicación
│   │   │   ├── Home.php
│   │   │   ├── AuthController.php
│   │   │   ├── AdminController.php
│   │   │   ├── Productos.php
│   │   │   ├── Carrito.php
│   │   │   ├── CourseController.php
│   │   │   ├── QuestionnaireController.php
│   │   │   └── ...
│   │   ├── Models/          # Modelos de datos
│   │   ├── Views/           # Vistas de la aplicación
│   │   ├── Config/          # Archivos de configuración
│   │   └── Database/        # Migraciones y seeds
│   ├── public/              # Archivos públicos (CSS, JS, imágenes)
│   ├── system/              # Framework CodeIgniter 4
│   ├── writable/            # Archivos escribibles (logs, cache, uploads)
│   └── composer.json        # Dependencias PHP
└── README.md
```

## 🎯 Funcionalidades Principales

### E-commerce

- **Catálogo de productos**: Visualización de productos disponibles
- **Carrito de compras**: Agregar, eliminar y gestionar productos
- **Proceso de pago**: Confirmación y registro de compras

### Gestión de Cursos

- Creación y administración de cursos/capacitaciones
- Asignación de cuestionarios a cursos
- Gestión de usuarios en cursos

### Sistema de Cuestionarios

- Creación de cuestionarios con múltiples preguntas
- Sistema de respuestas
- Vinculación con cursos y eventos

### Autenticación y Usuarios

- Registro de nuevos usuarios
- Inicio de sesión
- Gestión de sesiones
- Panel de administración de usuarios

## 🔧 Configuración Avanzada

### Variables de Entorno Docker

Puedes personalizar la configuración usando variables de entorno:

```bash
# Puerto del servidor web (por defecto: 80)
CONT_PORT=80

# Directorio de datos de MySQL (por defecto: ./mysql_lib)
MYSQLDBCONT_DATA_DIR=./mysql_lib

# Directorio del proyecto (por defecto: ./www)
CONT_PROJECTS_DIR=./www

# Directorio de configuración PHP (por defecto: ./php-config)
CONT_PHP_CONF_DIR=./php-config
```

Ejemplo de uso:

```bash
CONT_PORT=8080 docker-compose up -d
```

### Acceso al Contenedor

Para acceder al terminal del contenedor PHP:

```bash
docker-compose exec www bash
```

O usando el script proporcionado (Linux/Mac):

```bash
bash cont-terminal.sh
```

## 🚀 Comandos Útiles

### Iniciar los servicios

```bash
docker-compose up -d
```

### Detener los servicios

```bash
docker-compose down
```

### Ver logs

```bash
docker-compose logs -f www
docker-compose logs -f mysql
```

### Reiniciar un servicio específico

```bash
docker-compose restart www
docker-compose restart mysql
```

### Reconstruir contenedores

```bash
docker-compose up -d --build
```

### Limpiar todo (incluyendo volúmenes)

```bash
docker-compose down -v
```

## 🧪 Desarrollo

### Ejecutar migraciones

```bash
docker-compose exec www php /var/www/html/spark migrate
```

### Ejecutar seeds

```bash
docker-compose exec www php /var/www/html/spark db:seed NombreDelSeed
```

### Ver errores de PHP

Los logs de PHP están disponibles en:

```bash
docker-compose exec www tail -f /var/log/php8.1-fpm.log
```

Los logs de CodeIgniter están en: `www/writable/logs/`

## 📝 Notas de Desarrollo

- El proyecto está configurado para desarrollo. Para producción, cambia `CI_ENVIRONMENT` en el archivo `.env`
- Los archivos estáticos se sirven desde `www/public/`
- Las imágenes y archivos subidos se almacenan en `www/writable/uploads/`
- Asegúrate de tener permisos de escritura en `www/writable/`

## 🔒 Seguridad

⚠️ **Importante para producción**:

1. Cambia las contraseñas por defecto de MySQL
2. Actualiza `encryption.key` en el archivo `.env`
3. Configura `app.forceGlobalSecureRequests = true` para HTTPS
4. Revisa y ajusta los permisos de archivos
5. Deshabilita el modo desarrollo (`CI_ENVIRONMENT = production`)

## 🤝 Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto utiliza la licencia MIT (ver archivo LICENSE en `www/LICENSE`).

## 🆘 Soporte

Para problemas o preguntas:
- Revisa los logs: `docker-compose logs`
- Verifica la configuración de Docker
- Asegúrate de que los puertos 80 y 8080 estén disponibles

## 📚 Recursos Adicionales

- [Documentación de CodeIgniter 4](https://codeigniter.com/user_guide/)
- [Documentación de Docker](https://docs.docker.com/)
- [Documentación de Docker Compose](https://docs.docker.com/compose/)

---

**Desarrollado con ❤️ usando CodeIgniter 4 y Docker**
