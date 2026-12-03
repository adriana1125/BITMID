# BitMID: Google reCAPTCHA v3 (desarrollo local)

Se ha migrado el CAPTCHA de casilla a reCAPTCHA v3 en inicio de sesión, registro y contacto (tanto `/contacto` como el formulario de la página inicial). Recuperación de contraseña y el resto de los formularios se mantienen sin cambios. La segunda etapa de registro conserva su autorización por sesión.

## 1. Configurar cada equipo

Desde la carpeta `BitMID` del proyecto, instala las dependencias de Composer si aún no existen (`composer install`). Si es una instalación nueva, copia `.env.example` como `.env` y ejecuta `php artisan key:generate`. Si ya tienes un `.env`, **no lo reemplaces**: conserva la configuración de tu base de datos, APP_KEY, correo y demás servicios.

Configura o sustituye estas variables en tu `.env` (evita duplicados):

```dotenv
RECAPTCHA_SITE_KEY=6LeemD4uAAAAAK1eB2xEUrwez5HuhnVC1Q7vEpS7
RECAPTCHA_SECRET_KEY=PEGA_AQUI_LA_CLAVE_SECRETA_DE_DESARROLLO
RECAPTCHA_MIN_SCORE=0.5
RECAPTCHA_ALLOWED_HOSTS=127.0.0.1
```

La clave secreta se entrega separadamente en `.env.recaptcha.local`; copia su contenido al `.env` existente. Laravel no carga automáticamente ese archivo. El repositorio ignora ambos archivos. Comparte las credenciales únicamente con colaboradores autorizados mediante un canal privado o gestor de secretos; nunca por un commit, repositorio público, JavaScript ni una carpeta bajo `public/`. Utiliza claves diferentes para producción. Si la clave secreta ya se compartió por un canal no destinado a secretos, reemplázala y distribuye la nueva a tu equipo.

En Google reCAPTCHA confirma que tu clave es de **tipo basado en puntuación (v3)**, que la clave secreta corresponde a esa clave pública y que el dominio de desarrollo `127.0.0.1` está permitido. Mantén activa la validación de dominios. No incluyas esquema (`http://`), puerto ni ruta en el dominio. Si Google exige `localhost` para tu clave de desarrollo, autorízalo en Google y cambia también `RECAPTCHA_ALLOWED_HOSTS` a `localhost` (o añade ambos separados por coma); accede por el host autorizado. No se ha verificado la clave real contra Google.

Limpia la caché de Laravel e inicia el servidor:

```bash
php artisan optimize:clear
php artisan serve --host=127.0.0.1 --port=8000
```

Abre `http://127.0.0.1:8000/login`, `/registro` o `/contacto`. Mantén la configuración y los datos existentes del proyecto: sus páginas de catálogo dependen de tablas de base de datos que no se crean con esta migración.

## 2. Comportamiento

- No hay casilla ni selección de imágenes. El botón se habilita al inicializar JavaScript. Google carga únicamente en páginas con un formulario protegido y el token se genera al enviar el formulario.
- Se envía `g-recaptcha-response` al servidor, nunca la clave secreta al navegador. El servidor consulta `siteverify` y requiere `success=true`, puntuación entre el umbral y 1, acción esperada (`login`, `registro` o `contacto`) y coincidencia exacta del hostname con la lista configurada. Google comprueba caducidad y uso único del token.
- Si falla la carga, el token, la puntuación o cualquier validación, el envío no se autoriza. La interfaz permite reintentar con un token nuevo. El umbral de 0.5 puede resultar exigente durante el desarrollo; consulta la consola de Google antes de ajustarlo. No se han añadido excepciones de seguridad para el entorno local.
- La insignia de reCAPTCHA de Google se conserva. No se modificaron los flujos de sesión demo, envío de correo ni recuperación de contraseña.

## 3. Pruebas

Con las dependencias del proyecto instaladas, ejecuta:

```bash
php artisan test --filter=RecaptchaV3Test
```

Estas pruebas simulan Google mediante `Http::fake()`, no requieren las claves reales y comprueban la validación, el flujo de registro y las vistas. Las pruebas preexistentes de otras páginas pueden requerir configurar las tablas de negocio del proyecto. Prueba manualmente los tres formularios en el navegador con conexión a Internet. Comprueba también que la recuperación de contraseña no muestra la insignia.

La integración usa el endpoint clásico compatible con reCAPTCHA v3. Referencia: https://developers.google.com/recaptcha/docs/v3 y https://developers.google.com/recaptcha/docs/verify.
