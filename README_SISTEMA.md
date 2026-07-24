# Sistema Integrado de Gestión de Tickets de Atención - UCV

## Descripción
Sistema completo de gestión de tickets para la Universidad César Vallejo que permite a estudiantes, trabajadores y administradores gestionar solicitudes de manera eficiente.

## Características

### Roles del Sistema
1. **Alumno**: Puede crear, ver y modificar tickets (solo si están en borrador)
2. **Trabajador**: Recibe tickets, puede atenderlos y enviarlos a otros usuarios
3. **Administrador**: Ve todos los tickets, asigna el primer envío y puede cerrar tickets

### Funcionalidades Principales
- ✅ Sistema de autenticación completo
- ✅ Creación y gestión de tickets
- ✅ Bandeja de entrada para trabajadores
- ✅ Sistema de hoja de ruta (trazabilidad)
- ✅ Atención de tickets con archivos adjuntos
- ✅ Envío de tickets entre usuarios
- ✅ Panel administrativo con estadísticas
- ✅ Descarga de archivos adjuntos

## Instalación

### Requisitos
- PHP 8.1 o superior
- MySQL 5.7 o superior
- Composer
- Node.js y NPM

### Pasos de Instalación

1. **Configurar la base de datos en `.env`**:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bdProgramaTickets
DB_USERNAME=root
DB_PASSWORD=
```

2. **Instalar dependencias**:
```bash
composer install
npm install
```

3. **Generar clave de aplicación**:
```bash
php artisan key:generate
```

4. **Ejecutar migraciones**:
```bash
php artisan migrate
```

5. **Ejecutar seeders (crear roles y usuarios de prueba)**:
```bash
php artisan db:seed
```

6. **Crear enlace simbólico para almacenamiento**:
```bash
php artisan storage:link
```

7. **Compilar assets (opcional)**:
```bash
npm run build
```

## Usuarios de Prueba

Después de ejecutar los seeders, puedes usar estos usuarios:

### Administrador
- **Email**: admin@ucv.edu.pe
- **Contraseña**: password
- **Rol**: Administrador

### Trabajador
- **Email**: trabajador@ucv.edu.pe
- **Contraseña**: password
- **Rol**: Trabajador

### Alumno
- **Email**: alumno@ucv.edu.pe
- **Contraseña**: password
- **Rol**: Alumno

## Estructura del Proyecto

```
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php      # Autenticación
│       ├── TicketController.php    # Gestión de tickets (alumnos)
│       ├── BandejaController.php   # Bandeja de entrada (trabajadores)
│       └── AdminController.php     # Panel administrativo
├── Models/
│   ├── User.php                    # Modelo de usuario
│   ├── Rol.php                     # Modelo de rol
│   ├── Ticket.php                  # Modelo de ticket
│   ├── RutaTicket.php              # Modelo de hoja de ruta
│   └── AtencionTicket.php         # Modelo de atención

database/
├── migrations/                     # Migraciones de base de datos
└── seeders/                        # Seeders para datos iniciales

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php          # Layout principal
    ├── auth/
    │   └── login.blade.php        # Pantalla de login
    ├── tickets/                   # Vistas de tickets
    ├── bandeja/                   # Vistas de bandeja
    └── admin/                     # Vistas de administración
```

## Flujo del Sistema

1. **Alumno crea ticket** → Estado: "borrador"
2. **Alumno envía ticket** → Estado: "enviado" → Se asigna al Administrador
3. **Administrador asigna** → Estado: "en_proceso" → Se envía a Trabajador
4. **Trabajador atiende** → Estado: "atendido" → Puede enviar a otro usuario
5. **Administrador cierra** → Estado: "cerrado/aprobado/rechazado/anulado"

## Estados de Tickets

- **borrador**: Ticket creado pero no enviado
- **enviado**: Ticket enviado, esperando asignación
- **en_proceso**: Ticket asignado y en proceso
- **atendido**: Ticket atendido por un trabajador
- **cerrado**: Ticket cerrado definitivamente
- **aprobado**: Ticket aprobado
- **rechazado**: Ticket rechazado
- **anulado**: Ticket anulado

## Rutas Principales

- `/` - Login
- `/tickets` - Mis Tickets (Alumnos)
- `/tickets/create` - Crear Ticket
- `/bandeja` - Bandeja de Entrada (Trabajadores/Admin)
- `/admin/dashboard` - Panel Administrativo

## Notas Importantes

- Los archivos se almacenan en `storage/app/public/tickets` y `storage/app/public/atenciones`
- Asegúrate de tener permisos de escritura en la carpeta `storage`
- El sistema usa autenticación por sesión
- Los roles se asignan automáticamente según el usuario

## Solución de Problemas

### Error de conexión a la base de datos
- Verifica las credenciales en `.env`
- Asegúrate de que MySQL esté corriendo
- Crea la base de datos si no existe: `CREATE DATABASE bdProgramaTickets;`

### Error de permisos en storage
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Limpiar caché
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Desarrollo

Para desarrollo con hot-reload:
```bash
npm run dev
php artisan serve
```

## Licencia
Proyecto académico - Universidad César Vallejo

