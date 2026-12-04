-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para bitmid
CREATE DATABASE IF NOT EXISTS `bitmid` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `bitmid`;

-- Volcando estructura para tabla bitmid.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.cache: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.cache_locks: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.cat_contenido
CREATE TABLE IF NOT EXISTS `cat_contenido` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_seccion` bigint unsigned NOT NULL,
  `contenido` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `usuario` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cat_contenido_id_seccion_foreign` (`id_seccion`),
  CONSTRAINT `cat_contenido_id_seccion_foreign` FOREIGN KEY (`id_seccion`) REFERENCES `cat_secciones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.cat_contenido: ~27 rows (aproximadamente)
INSERT INTO `cat_contenido` (`id`, `id_seccion`, `contenido`, `fecha`, `usuario`) VALUES
	(1, 1, '{"titulo":"Programas a la medida de tu empresa","descripcion":"Creamos soluciones de software personalizadas para mejorar los procesos de tu empresa."}', '2026-11-23', NULL),
	(2, 2, '{"titulo":"Sitios web y aplicaciones web para tu negocio","descripcion":"Diseñamos y desarrollamos sitios web y aplicaciones que impulsan la presencia digital de tu negocio."}', '2026-11-23', NULL),
	(3, 3, '{"titulo":"Soporte tecnológico para tu empresa","descripcion":"Ofrecemos mantenimiento y soporte técnico para mantener tus equipos y sistemas funcionando correctamente."}', '2026-11-23', NULL),
	(4, 4, '{"titulo":"Protección de tus datos y sistemas","descripcion":"Implementamos estrategias de ciberseguridad para proteger la información y los sistemas de tu empresa."}', '2026-11-23', NULL),
	(5, 5, '{"nombre": "Orlabel Azcorra", "etiqueta": "LATI", "descripcion": "Encargada de gestión de proyectos, programación front-end y servicios de repostería integral"}', '2026-12-03', 'sistema'),
	(6, 6, '{"nombre": "Juan Sanchez", "etiqueta": "LATI", "descripcion": "Encargado de bases de datos, relaciones publicas y responsabilidad social"}', '2026-12-03', 'sistema'),
	(7, 7, '{"nombre": "Emmanuel Soto", "etiqueta": "LATI", "descripcion": "Encargado de programación back-end, seguridad informática y sistemas de comunicación"}', '2026-12-03', 'sistema'),
	(8, 8, '{"nombre": "Daniel Tun", "etiqueta": "LATI", "descripcion": "Encargado de programación full-stack, diseño gráfico y marketing digital"}', '2026-12-03', 'sistema'),
	(9, 9, '{"nombre": "Adriana Rodriguez", "etiqueta": "LATI", "descripcion": "Encargada de sistemas de información, análisis de datos y servicios de catering"}', '2026-12-03', 'sistema'),
	(10, 10, '{"titulo": "Soluciones tecnológicas que conectan tu empresa", "colorTexto": "white", "descripcion": "Gestiona ventas, clientes, inventario y proyectos desde un solo panel inteligente."}', '2026-12-03', 'sistema'),
	(11, 11, '{"titulo": "Nosotros", "subtitulo": "Somos una empresa de TI 100% yucateca.", "descripcion": "Brindamos soluciones tecnológicas a la medida de las necesidades de cada empresa, ayudándolas a mejorar sus procesos y aprovechar al máximo la tecnología."}', '2026-12-03', 'sistema'),
	(12, 12, '{"estadisticas": [{"titulo": "+50", "descripcion": "Proyectos completados"}, {"titulo": "+30", "descripcion": "Clientes satisfechos"}, {"titulo": "24/7", "descripcion": "Soporte técnico"}, {"titulo": "99%", "descripcion": "Disponibilidad"}]}', '2026-12-03', 'sistema'),
	(13, 13, '{"titulo": "Impulsamos la transformación digital de tu empresa", "ventajas": [{"titulo": "✅ Soluciones a medida", "descripcion": "Diseñamos herramientas adaptadas a las necesidades específicas de cada empresa."}, {"titulo": "✅ Seguridad de la información", "descripcion": "Protegemos los datos mediante buenas prácticas y procedimientos confiables."}, {"titulo": "✅ Soporte continuo", "descripcion": "Acompañamos a nuestros clientes antes, durante y después de la implementación."}, {"titulo": "✅ Innovación tecnológica", "descripcion": "Utilizamos herramientas modernas y escalables para impulsar el crecimiento empresarial."}], "encabezado": "¿POR QUÉ ELEGIRNOS?"}', '2026-12-03', 'sistema'),
	(14, 14, '{"titulo": "PROCESO DE TRABAJO", "subtitulo": "¿Cómo trabajamos?", "descripcion": "Acompañamos a nuestros clientes en cada etapa del proyecto para garantizar resultados efectivos."}', '2026-12-03', 'sistema'),
	(15, 15, '{"numero": "1", "titulo": "Diagnóstico", "detalle": "Analizamos las necesidades, objetivos y procesos actuales de tu empresa. Identificamos problemas, oportunidades de mejora y áreas donde la tecnología puede ayudarte a trabajar de manera más eficiente.", "descripcion": "Analizamos las necesidades y objetivos de la empresa para identificar oportunidades de mejora."}', '2026-12-03', 'sistema'),
	(16, 16, '{"numero": "2", "titulo": "Diseño", "detalle": "A partir de los resultados del diagnóstico, definimos una propuesta tecnológica adaptada a las necesidades de tu empresa. Organizamos los requerimientos y planeamos cómo funcionará la solución.", "descripcion": "Diseñamos una solución tecnológica adaptada a los requerimientos específicos del cliente."}', '2026-12-03', 'sistema'),
	(17, 17, '{"numero": "3", "titulo": "Implementación", "detalle": "Desarrollamos e integramos la solución tecnológica propuesta. Realizamos las configuraciones y pruebas necesarias para comprobar que funcione correctamente y responda a los objetivos establecidos.", "descripcion": "Desarrollamos e integramos la solución asegurando un funcionamiento eficiente."}', '2026-12-03', 'sistema'),
	(18, 18, '{"numero": "4", "titulo": "Soporte", "detalle": "Brindamos acompañamiento después de implementar la solución. Atendemos dudas, identificamos posibles incidencias y ayudamos a mantener el funcionamiento adecuado del sistema.", "descripcion": "Brindamos acompañamiento continuo para garantizar el correcto desempeño del sistema."}', '2026-12-03', 'sistema'),
	(19, 19, '{"titulo": "¿Tienes un proyecto en mente?", "subtitulo": "Cuéntanos sobre tu proyecto y nos pondremos en contacto contigo."}', '2026-12-03', 'sistema'),
	(20, 20, '{"titulo": "Ubicación", "direccion": "Torre TheSky piso 15, Tablaje Catastral 31579, Periférico Norte, Temozón Norte C.P. 97302, Mérida, Yucatán."}', '2026-12-03', 'sistema'),
	(21, 21, '{\r\n        "empresa": "BITMID",\r\n        "descripcion": "Soluciones tecnológicas para tu empresa.",\r\n        "navegacion": [\r\n            {\r\n                "nombre": "Inicio",\r\n                "ruta": "inicio"\r\n            },\r\n            {\r\n                "nombre": "Servicios",\r\n                "ruta": "servicios"\r\n            },\r\n            {\r\n                "nombre": "Nosotros",\r\n                "ruta": "nosotros"\r\n            },\r\n            {\r\n                "nombre": "Contacto",\r\n                "ruta": "contacto"\r\n            }\r\n        ],\r\n        "contacto": {\r\n            "correo": "contacto@bitmid.com",\r\n            "ubicacion": "Mérida, Yucatán"\r\n        },\r\n        "redes": [\r\n            {\r\n                "nombre": "Facebook",\r\n                "url": "https://www.facebook.com",\r\n                "icono": "fa-facebook"\r\n            },\r\n            {\r\n                "nombre": "Instagram",\r\n                "url": "https://www.instagram.com",\r\n                "icono": "fa-instagram"\r\n            },\r\n            {\r\n                "nombre": "LinkedIn",\r\n                "url": "https://www.linkedin.com",\r\n                "icono": "fa-linkedin-in"\r\n            },\r\n            {\r\n                "nombre": "X (Twitter)",\r\n                "url": "https://twitter.com",\r\n                "icono": "fa-x-twitter"\r\n            }\r\n        ],\r\n        "derechos": "Todos los derechos reservados."\r\n    }', '2026-12-03', 'sistema'),
	(22, 22, '{\r\n        "titulo": "Desarrollo de software",\r\n        "icono": "💻",\r\n        "descripcion": "Cuéntanos qué necesita tu empresa. Nuestro equipo analizará tu solicitud para desarrollar una solución tecnológica adaptada a tus procesos.",\r\n        "tituloFormulario": "Describe tu proyecto",\r\n        "descripcionFormulario": "Completa la siguiente información para que podamos conocer tus necesidades."\r\n    }', '2026-12-03', 'sistema'),
	(23, 23, '{\r\n        "titulo": "Soluciones web",\r\n        "icono": "🌐",\r\n        "descripcion": "Cuéntanos qué tipo de presencia digital necesita tu empresa. Queremos ayudarte a crear una solución web que se adapte a tus objetivos y necesidades.",\r\n        "tituloFormulario": "Describe tu proyecto web",\r\n        "descripcionFormulario": "Comparte con nosotros los detalles de la página o aplicación que deseas desarrollar."\r\n    }', '2026-12-03', 'sistema'),
	(24, 24, '{\r\n        "titulo": "Soporte tecnológico",\r\n        "icono": "⚙️",\r\n        "descripcion": "Cuéntanos qué inconvenientes tecnológicos presenta tu empresa. Queremos ayudarte a mantener tus equipos y sistemas funcionando correctamente.",\r\n        "tituloFormulario": "Describe tu necesidad de soporte",\r\n        "descripcionFormulario": "Proporciona información sobre el problema para que podamos comprender mejor tu situación."\r\n    }', '2026-12-03', 'sistema'),
	(25, 25, '{"icono": "🔒", "titulo": "Ciberseguridad", "descripcion": "La seguridad de tu empresa es importante. Cuéntanos qué aspectos deseas proteger o qué riesgos digitales te preocupan para encontrar una solución adecuada.", "tituloFormulario": "Describe tus necesidades de seguridad", "descripcionFormulario": "Comparte con nosotros la situación actual de tu empresa y qué tipo de protección necesitas."}', '2026-12-03', 'sistema'),
	(26, 26, '{"titulo": "Bienvenido de nuevo", "correoLabel": "Correo electrónico", "descripcion": "Ingresa tus credenciales para acceder al sistema.", "enlaceVolver": "← Volver al sitio", "textoCaptcha": "Iniciar sesión", "tituloPagina": "Iniciar Sesión | BitMID", "passwordLabel": "Contraseña", "enlaceRecuperar": "¿Olvidaste tu contraseña?", "correoPlaceholder": "ejemplo@bitmid.com", "passwordPlaceholder": "••••••••"}', '2026-12-03', 'sistema'),
	(27, 27, '{"titulo": "Recuperar contraseña", "textoBoton": "Enviar enlace", "descripcion": "Ingresa tu correo electrónico y te enviaremos instrucciones", "tituloPagina": "Recuperar Contraseña", "mensajeCorreo": "Correo electrónico", "textoRegresar": "← Regresar al inicio de sesión", "placeholderCorreo": "ejemplo@correo.com"}', '2026-12-03', 'sistema');

-- Volcando estructura para tabla bitmid.cat_secciones
CREATE TABLE IF NOT EXISTS `cat_secciones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre_seccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.cat_secciones: ~27 rows (aproximadamente)
INSERT INTO `cat_secciones` (`id`, `nombre_seccion`, `status`, `fecha_creacion`, `tipo`) VALUES
	(1, 'Desarrollo de software', 1, '2026-11-23 22:24:44', 'servicio'),
	(2, 'Soluciones web', 1, '2026-11-23 22:24:44', 'servicio'),
	(3, 'Soporte tecnológico', 1, '2026-11-23 22:24:44', 'servicio'),
	(4, 'Ciberseguridad', 1, '2026-11-23 22:24:44', 'servicio'),
	(5, 'Orlabel Azcorra', 1, '2026-12-03 07:14:31', 'integrante'),
	(6, 'Juan Sanchez', 1, '2026-12-03 07:14:31', 'integrante'),
	(7, 'Emmanuel Soto', 1, '2026-12-03 07:14:31', 'integrante'),
	(8, 'Daniel Tun', 1, '2026-12-03 07:14:31', 'integrante'),
	(9, 'Adriana Rodriguez', 1, '2026-12-03 07:14:31', 'integrante'),
	(10, 'Hero Inicio', 1, '2026-12-03 07:27:11', 'hero_inicio'),
	(11, 'Nosotros Inicio', 1, '2026-12-03 19:12:12', 'nosotros_inicio'),
	(12, 'Estadísticas Inicio', 1, '2026-12-03 19:20:49', 'estadisticas_inicio'),
	(13, 'Ventajas Inicio', 1, '2026-12-03 19:30:09', 'ventajas_inicio'),
	(14, 'Proceso Inicio', 1, '2026-12-03 19:35:16', 'proceso_inicio'),
	(15, 'Diagnóstico', 1, '2026-12-03 19:35:16', 'paso_proceso'),
	(16, 'Diseño', 1, '2026-12-03 19:35:16', 'paso_proceso'),
	(17, 'Implementación', 1, '2026-12-03 19:35:16', 'paso_proceso'),
	(18, 'Soporte', 1, '2026-12-03 19:35:16', 'paso_proceso'),
	(19, 'Contacto Inicio', 1, '2026-12-03 19:47:31', 'contacto_inicio'),
	(20, 'Ubicación Contacto', 1, '2026-12-03 19:58:52', 'ubicacion_contacto'),
	(21, 'Footer', 1, '2026-12-03 20:06:32', 'footer'),
	(22, 'Solicitud Desarrollo de Software', 1, '2026-12-03 20:28:20', 'solicitud_desarrollo'),
	(23, 'Solicitud Soluciones Web', 1, '2026-12-03 20:35:39', 'solicitud_web'),
	(24, 'Solicitud Soporte Tecnológico', 1, '2026-12-03 20:41:06', 'solicitud_soporte'),
	(25, 'Solicitud de Ciberseguridad', 1, '2026-12-03 20:44:04', 'solicitud_ciberseguridad'),
	(26, 'Inicio de sesión', 1, '2026-12-03 20:48:08', 'inicio_sesion'),
	(27, 'Recuperar contraseña', 1, '2026-12-03 20:52:36', 'recuperar_password');

-- Volcando estructura para tabla bitmid.cat_vinculos
CREATE TABLE IF NOT EXISTS `cat_vinculos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_seccion` bigint unsigned NOT NULL,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cat_vinculos_id_seccion_foreign` (`id_seccion`),
  CONSTRAINT `cat_vinculos_id_seccion_foreign` FOREIGN KEY (`id_seccion`) REFERENCES `cat_secciones` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.cat_vinculos: ~16 rows (aproximadamente)
INSERT INTO `cat_vinculos` (`id`, `id_seccion`, `url`, `status`, `fecha_creacion`) VALUES
	(1, 1, 'images/software.jpg', 1, '2026-11-23 22:46:20'),
	(2, 2, 'images/web.jpg', 1, '2026-11-23 22:46:20'),
	(3, 3, 'images/soporte.jpg', 1, '2026-11-23 22:46:20'),
	(4, 4, 'images/ciberseguridad.jpg', 1, '2026-11-23 22:46:20'),
	(5, 5, 'images/orla.jpeg', 1, '2026-12-03 07:14:31'),
	(6, 6, 'images/juan.jpeg', 1, '2026-12-03 07:14:31'),
	(7, 7, 'images/ema.jpeg', 1, '2026-12-03 07:14:31'),
	(8, 8, 'images/daniel.jpeg', 1, '2026-12-03 07:14:31'),
	(9, 9, 'images/adri.jpeg', 1, '2026-12-03 07:14:31'),
	(10, 10, 'images/bitmid.mp4', 1, '2026-12-03 07:27:11'),
	(11, 11, 'images/nosotros.png', 1, '2026-12-03 19:12:12'),
	(12, 15, 'images/diagnostico1.jpg', 1, '2026-12-03 19:35:16'),
	(13, 16, 'images/diseñoweb.jpg', 1, '2026-12-03 19:35:16'),
	(14, 17, 'images/implementacion5.jpg', 1, '2026-12-03 19:35:16'),
	(15, 18, 'images/soporte5.jpg', 1, '2026-12-03 19:35:16'),
	(16, 20, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1466.699522172578!2d-89.61356444132609!3d21.043895503644116!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f56773cf7fc08c3%3A0x7564912c3dde335e!2sTheSky!5e1!3m2!1ses-419!2smx!4v1795386569135!5m2!1ses-419!2smx', 1, '2026-12-03 19:58:52');

-- Volcando estructura para tabla bitmid.empresas
CREATE TABLE IF NOT EXISTS `empresas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `giro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empleados` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sitio_web` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `empresa` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `administracion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.empresas: ~3 rows (aproximadamente)
INSERT INTO `empresas` (`id`, `nombre`, `correo`, `password`, `giro`, `empleados`, `estado`, `telefono`, `sitio_web`, `descripcion`, `created_at`, `updated_at`, `empresa`, `administracion`) VALUES
	(1, 'Empresa Hola', 'daniel@tun.com', '$2y$12$2Ff6kXD/DwMqMJWpX9BVI.8GyLDBQDOvinz2Dgrc0xtCNnNfd9alW', 'comercio', '11-50', 'Durango', NULL, NULL, NULL, '2026-12-04 08:00:56', '2026-12-04 08:00:56', 'Empresa Hola', 'papel'),
	(2, 'Empresa SicSeven', 'orla@azcorra.com', '$2y$12$KOvV1zC7WWW4jhog0bSROuyldN2.wfw4i7foG3SISSBb0XDl5PkyO', 'industrial', '51-250', 'Nayarit', '99984', 'asdfasdfa', 'Hola muchogusto', '2026-12-04 08:02:53', '2026-12-04 08:19:23', 'Empresa SicSeven', 'software'),
	(3, 'Empresa Latis', 'adri@rodriguez', '$2y$12$QqEfUSpqQF6/B0EQ1MJQG.Mzpqic5phCLIAh6PgJ8/5SLmZB4/Ixa', 'industrial', '251+', 'Chiapas', NULL, NULL, NULL, '2026-12-04 08:39:00', '2026-12-04 08:39:00', 'Empresa Latis', 'papel');

-- Volcando estructura para tabla bitmid.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.failed_jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.job_batches: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.migrations: ~8 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_23_213451_create_empresas_table', 2),
	(5, '2026_11_23_215814_create_cat_secciones_table', 3),
	(6, '2026_11_23_215830_create_cat_vinculos_table', 3),
	(7, '2026_11_23_215839_create_cat_contenido_table', 3),
	(8, '2026_12_03_065849_agregar_tipo_a_cat_secciones', 4);

-- Volcando estructura para tabla bitmid.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.password_reset_tokens: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bitmid.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.sessions: ~2 rows (aproximadamente)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('1PJVzwJJxye7kf0xMvm8CrdKTwDLRKurKX75T8r0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 OPR/140.0.0.0', 'eyJfdG9rZW4iOiI3VkZBUVA1cFlQNDdDdVpTZDhTcFY5TFVzdU9nTTBBdGFPU2c3WThCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zb2x1Y2lvbmVzIiwicm91dGUiOiJzb2x1Y2lvbmVzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795392247),
	('D1KRaFOrktkI3S63UtpqnK8KEUOH3pcCr2tCtp3t', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 OPR/140.0.0.0', 'eyJfdG9rZW4iOiJVUGlnZFNKZm4xNGtEMU1ERTFnU0xOeVc5MjY4WjJySGY1UmRaVk1QIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wZXJmaWwiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795211047);

-- Volcando estructura para tabla bitmid.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bitmid.users: ~0 rows (aproximadamente)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
