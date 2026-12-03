<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Obtener los servicios de BitMID
function obtenerServicios()
{
    return [
        [
            'icono' => '💻',
            'nombre' => 'Desarrollo de software',
            'descripcion' => 'Creamos sistemas personalizados para mejorar los procesos de tu empresa.',
            'detalle' => 'Desarrollamos soluciones de software adaptadas a las necesidades de cada empresa. Creamos sistemas que permiten automatizar actividades, organizar información y optimizar los procesos de trabajo. Nuestro objetivo es facilitar las operaciones de tu negocio mediante herramientas tecnológicas funcionales y personalizadas.',
            'ruta' => '/servicios/desarrollo-software'
        ],
        [
            'icono' => '🌐',
            'nombre' => 'Soluciones web',
            'descripcion' => 'Diseñamos páginas y aplicaciones web modernas, rápidas y adaptables.',
            'detalle' => 'Diseñamos y desarrollamos páginas web y aplicaciones modernas, intuitivas y adaptables a diferentes dispositivos. Creamos espacios digitales que permiten presentar tu empresa, ofrecer servicios y mejorar la comunicación con tus clientes.',
            'ruta' => '/servicios/soluciones-web'
        ],
        [
            'icono' => '⚙️',
            'nombre' => 'Soporte tecnológico',
            'descripcion' => 'Te ayudamos a mantener y mejorar la infraestructura tecnológica.',
            'detalle' => 'Brindamos acompañamiento para mantener los equipos, sistemas y herramientas tecnológicas de tu empresa en buen funcionamiento. Identificamos problemas, ofrecemos asistencia técnica y proponemos mejoras para reducir interrupciones y facilitar el trabajo diario.',
            'ruta' => '/servicios/soporte-tecnologico'
        ],
        [
            'icono' => '🔒',
            'nombre' => 'Ciberseguridad',
            'descripcion' => 'Protegemos la información y los sistemas de tu empresa.',
            'detalle' => 'Ayudamos a proteger los sistemas y la información de tu empresa frente a riesgos digitales. Identificamos posibles vulnerabilidades, proponemos medidas de prevención y promovemos buenas prácticas para mantener seguros los datos y recursos tecnológicos.',
            'ruta' => '/servicios/ciberseguridad'
        ]
    ];
}


// ========================================
// PÁGINA DE INICIO
// ========================================

Route::get('/', function () {

    $servicios = obtenerServicios();

    return view('inicio', compact('servicios'));

})->name('inicio');


// ========================================
// INICIO DE SESIÓN
// ========================================

Route::get('/login', function () {
    return view('login');
})->name('login');


// ========================================
// RECUPERAR CONTRASEÑA
// ========================================

Route::get('/recuperar-password', function () {
    return view('recuperar-password');
})->name('password.request');

Route::post('/recuperar-password', function () {
    return back()->with('success', 'Se ha enviado un enlace de recuperación.');
})->name('password.email');


// ========================================
// DASHBOARD CONSULTOR
// ========================================

Route::get('/dashboard-consultor', function () {
    return view('dashboard-consultor');
});


// ========================================
// REGISTRO
// ========================================

Route::get('/registro', function () {
    return view('registro');
})->name('registro');

Route::get('/registro-empresa', function () {
    return view('registro-empresa');
});

Route::get('/giro-empresa', function () {
    return view('giro-empresa');
});

Route::get('/tamano-empresa', function () {
    return view('tamano-empresa');
});

Route::get('/datos-empresa', function () {
    return view('datos-empresa');
});


// ========================================
// SESIÓN DE DEMOSTRACIÓN
// ========================================

Route::post('/sesion-demo', function () {

    session(['usuario_demo' => true]);

    return redirect()->route('servicios');

})->name('sesion.demo');


// ========================================
// CERRAR SESIÓN
// ========================================

Route::post('/cerrar-sesion', function () {

    session()->forget('usuario_demo');

    request()->session()->regenerateToken();

    return redirect()->route('inicio');

})->name('cerrar.sesion');


// ========================================
// PERFIL DE EMPRESA
// ========================================

Route::get('/perfil', function () {

    if (!session()->has('usuario_demo')) {
        return redirect()->route('login');
    }

    return view('perfil');

})->name('perfil');


// ========================================
// ACTUALIZAR INFORMACIÓN GENERAL
// ========================================

Route::post('/perfil/actualizar-general', function (\Illuminate\Http\Request $request) {

    $datos = $request->validate([
        'correo' => 'required|email',
        'nombre' => 'required|string|max:255',
        'giro' => 'required|string|max:100',
        'empleados' => 'required|string|max:100',
        'estado' => 'required|string|max:100',
        'municipio' => 'required|string|max:100',
    ]);

    session(['empresa_general' => $datos]);

    return redirect()->route('perfil')
        ->with('success', 'Información general actualizada correctamente.');

})->name('perfil.actualizar.general');


// ========================================
// ACTUALIZAR INFORMACIÓN COMPLEMENTARIA
// ========================================

Route::post('/perfil/actualizar-complementaria', function (\Illuminate\Http\Request $request) {

    $datos = $request->validate([
        'telefono' => 'required|string|max:20',
        'sitio_web' => 'nullable|string|max:255',
        'descripcion' => 'nullable|string|max:1000',
    ]);

    session(['empresa_complementaria' => $datos]);

    return redirect()->route('perfil')
        ->with('success', 'Información complementaria actualizada correctamente.');

})->name('perfil.actualizar.complementaria');


// ========================================
// SOLUCIONES (CONECTADA A LA BASE DE DATOS)
// ========================================

Route::get('/soluciones', function () {

    $secciones = DB::table('cat_secciones')
        ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
        ->join('cat_vinculos', 'cat_secciones.id', '=', 'cat_vinculos.id_seccion')
        ->where('cat_secciones.status', 1)
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_secciones.id',
            'cat_secciones.nombre_seccion',
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->get();

    foreach ($secciones as $seccion) {

        $contenido = json_decode($seccion->contenido, true);

        $seccion->titulo = $contenido['titulo'] ?? '';
        $seccion->descripcion = $contenido['descripcion'] ?? '';

    }

    return view('soluciones', compact('secciones'));

})->name('soluciones');


// ========================================
// CONTACTO
// ========================================

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');


// ========================================
// CATÁLOGO DE SERVICIOS
// ========================================

Route::get('/servicios', function () {

    if (!session()->has('usuario_demo')) {
        return redirect()->route('login');
    }

    $servicios = obtenerServicios();

    return view('servicios', compact('servicios'));

})->name('servicios');


// ========================================
// FORMULARIOS INDIVIDUALES DE SERVICIOS
// ========================================

Route::get('/servicios/desarrollo-software', function () {
    return view('servicios.desarrollo-software');
});

Route::get('/servicios/soluciones-web', function () {
    return view('servicios.soluciones-web');
});

Route::get('/servicios/soporte-tecnologico', function () {
    return view('servicios.soporte-tecnologico');
});

Route::get('/servicios/ciberseguridad', function () {
    return view('servicios.ciberseguridad');
});


// ========================================
// NOSOTROS
// ========================================

Route::get('/nosotros', function () {
    return view('nosotros');
})->name('nosotros');