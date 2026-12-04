<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Support\Recaptcha;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Obtener los servicios de BitMID


// Obtener los servicios de BitMID
function obtenerServicios()
{
    $secciones = DB::table('cat_secciones')
        ->join(
            'cat_contenido',
            'cat_secciones.id',
            '=',
            'cat_contenido.id_seccion'
        )
        ->join(
            'cat_vinculos',
            'cat_secciones.id',
            '=',
            'cat_vinculos.id_seccion'
        )
        ->where('cat_secciones.status', 1)
        ->where('cat_secciones.tipo', 'servicio')
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_secciones.id',
            'cat_secciones.nombre_seccion',
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->get();

    $servicios = [];

    foreach ($secciones as $seccion) {
        $contenido = json_decode($seccion->contenido, true);

        $ruta = match ((int) $seccion->id) {
            1 => route('servicios.desarrollo-software'),
            2 => route('servicios.soluciones-web'),
            3 => route('servicios.soporte-tecnologico'),
            4 => route('servicios.ciberseguridad'),
            default => null,
        };

        $servicios[] = [
            'id' => $seccion->id,
            'nombre' => $seccion->nombre_seccion,
            'titulo' => $contenido['titulo'] ?? '',
            'descripcion' => $contenido['descripcion'] ?? '',
            'detalle' => $contenido['descripcion'] ?? '',
            'imagen' => $seccion->url,
            'ruta' => $ruta,
        ];
    }

    return $servicios;
}

function obtenerFooter()
    {
        $registro = DB::table('cat_secciones')
            ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
            ->where('cat_secciones.tipo', 'footer')
            ->where('cat_secciones.status', 1)
            ->select('cat_contenido.contenido')
            ->first();

        if (!$registro) {
            return null;
        }

        return json_decode($registro->contenido, true);
    }

    // Obtener información de las solicitudes de servicios

function obtenerSolicitudServicio($tipo)
{
    $registro = DB::table('cat_secciones')
        ->join(
            'cat_contenido',
            'cat_secciones.id',
            '=',
            'cat_contenido.id_seccion'
        )
        ->where('cat_secciones.tipo', $tipo)
        ->where('cat_secciones.status', 1)
        ->select('cat_contenido.contenido')
        ->first();

    if (!$registro) {
        return null;
    }

    return json_decode($registro->contenido, true);
}

// ========================================
// PÁGINA DE INICIO
// ========================================

Route::get('/', function () {

    $footer = obtenerFooter();

    $servicios = obtenerServicios();

    // video inicio
    $seccionHero = DB::table('cat_secciones')
        ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
        ->join('cat_vinculos', 'cat_secciones.id', '=', 'cat_vinculos.id_seccion')
        ->where('cat_secciones.tipo', 'hero_inicio')
        ->where('cat_secciones.status', 1)
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->first();

    $hero = null;

    if ($seccionHero) {
        $contenido = json_decode($seccionHero->contenido, true);

        $hero = [
            'titulo' => $contenido['titulo'] ?? '',
            'descripcion' => $contenido['descripcion'] ?? '',
            'colorTexto' => $contenido['colorTexto'] ?? '#172033',
            'video' => $seccionHero->url,
        ];
    }

    //Seccion nosotros inicio

    $registroNosotros = DB::table('cat_secciones')
    ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
    ->join('cat_vinculos', 'cat_secciones.id', '=', 'cat_vinculos.id_seccion')
    ->where('cat_secciones.tipo', 'nosotros_inicio')
    ->where('cat_secciones.status', 1)
    ->where('cat_vinculos.status', 1)
    ->select(
        'cat_contenido.contenido',
        'cat_vinculos.url'
    )
    ->first();

    $nosotrosInicio = null;

    if ($registroNosotros) {
        $contenidoNosotros = json_decode($registroNosotros->contenido, true);

        $nosotrosInicio = [
            'titulo' => $contenidoNosotros['titulo'] ?? '',
            'subtitulo' => $contenidoNosotros['subtitulo'] ?? '',
            'descripcion' => $contenidoNosotros['descripcion'] ?? '',
            'imagen' => $registroNosotros->url,
        ];
    }

    // Sección de estadísticas
    $registroEstadisticas = DB::table('cat_secciones')
    ->join(
        'cat_contenido',
        'cat_secciones.id',
        '=',
        'cat_contenido.id_seccion'
    )
    ->where('cat_secciones.tipo', 'estadisticas_inicio')
    ->where('cat_secciones.status', 1)
    ->select('cat_contenido.contenido')
    ->first();

    $estadisticas = [];

    if ($registroEstadisticas) {
        $contenidoEstadisticas = json_decode(
            $registroEstadisticas->contenido,
            true
        );

        $estadisticas = $contenidoEstadisticas['estadisticas'] ?? [];
    }

    //Seccion ventajas
    $registroVentajas = DB::table('cat_secciones')
    ->join(
        'cat_contenido',
        'cat_secciones.id',
        '=',
        'cat_contenido.id_seccion'
    )
    ->where('cat_secciones.tipo', 'ventajas_inicio')
    ->where('cat_secciones.status', 1)
    ->select('cat_contenido.contenido')
    ->first();

    $ventajasInicio = [
        'encabezado' => '',
        'titulo' => '',
        'ventajas' => [],
    ];

    if ($registroVentajas) {
        $contenidoVentajas = json_decode(
            $registroVentajas->contenido,
            true
        );

        $ventajasInicio = [
            'encabezado' => $contenidoVentajas['encabezado'] ?? '',
            'titulo' => $contenidoVentajas['titulo'] ?? '',
            'ventajas' => $contenidoVentajas['ventajas'] ?? [],
        ];
    }

    //Seccion Procesos
    $registroProceso = DB::table('cat_secciones')
        ->join(
            'cat_contenido',
            'cat_secciones.id',
            '=',
            'cat_contenido.id_seccion'
        )
        ->where('cat_secciones.tipo', 'proceso_inicio')
        ->where('cat_secciones.status', 1)
        ->select('cat_contenido.contenido')
        ->first();

    $procesoInicio = [
        'titulo' => '',
        'subtitulo' => '',
        'descripcion' => '',
    ];

    if ($registroProceso) {
        $contenidoProceso = json_decode(
            $registroProceso->contenido,
            true
        );

        $procesoInicio = [
            'titulo' => $contenidoProceso['titulo'] ?? '',
            'subtitulo' => $contenidoProceso['subtitulo'] ?? '',
            'descripcion' => $contenidoProceso['descripcion'] ?? '',
        ];
    }

    $pasosProceso = DB::table('cat_secciones')
        ->join(
            'cat_contenido',
            'cat_secciones.id',
            '=',
            'cat_contenido.id_seccion'
        )
        ->join(
            'cat_vinculos',
            'cat_secciones.id',
            '=',
            'cat_vinculos.id_seccion'
        )
        ->where('cat_secciones.tipo', 'paso_proceso')
        ->where('cat_secciones.status', 1)
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_secciones.id',
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->get()
        ->map(function ($paso) {
            $contenido = json_decode($paso->contenido, true);

            return [
                'id' => $paso->id,
                'numero' => $contenido['numero'] ?? '',
                'titulo' => $contenido['titulo'] ?? '',
                'detalle' => $contenido['detalle'] ?? '',
                'descripcion' => $contenido['descripcion'] ?? '',
                'imagen' => $paso->url,
            ];
        })
        ->sortBy('numero')
        ->values();

    //Seccion contacto

    $registroContacto = DB::table('cat_secciones')
    ->join(
        'cat_contenido',
        'cat_secciones.id',
        '=',
        'cat_contenido.id_seccion'
    )
    ->where('cat_secciones.tipo', 'contacto_inicio')
    ->where('cat_secciones.status', 1)
    ->select('cat_contenido.contenido')
    ->first();

    $contactoInicio = [
        'titulo' => '',
        'subtitulo' => '',
    ];

    if ($registroContacto) {
        $contenidoContacto = json_decode(
            $registroContacto->contenido,
            true
        );

        $contactoInicio = [
            'titulo' => $contenidoContacto['titulo'] ?? '',
            'subtitulo' => $contenidoContacto['subtitulo'] ?? '',
        ];
    }

    return view('inicio', compact(
        'servicios',
        'hero',
        'nosotrosInicio',
        'estadisticas',
        'ventajasInicio',
        'procesoInicio',
        'pasosProceso',
        'contactoInicio',
        'footer'
    ));

})->name('inicio');


// ========================================
// INICIO DE SESIÓN
// ========================================

Route::get('/login', function () {
    $inicioSesion = obtenerSolicitudServicio('inicio_sesion');

    return view('login', compact('inicioSesion'));
})->name('login');

// ========================================
// RECUPERAR CONTRASEÑA
// ========================================

Route::get('/recuperar-password', function () {
    $recuperarPassword = obtenerSolicitudServicio('recuperar_password');

    return view('recuperar-password', compact('recuperarPassword'));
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

Route::get('/giro-empresa', function () {

    if (!session('registro_captcha_validado')) {
        return redirect()->route('registro');
    }

    return view('giro-empresa');

});

Route::get('/tamano-empresa', function () {

    if (!session('registro_captcha_validado')) {
        return redirect()->route('registro');
    }

    return view('tamano-empresa');

});

Route::get('/datos-empresa', function () {

    if (
        !session('registro_captcha_validado') ||
        !session('registro_empresa')
    ) {
        return redirect()->route('registro');
    }

    return view('datos-empresa');

})->name('datos.empresa');

// Validar CAPTCHA y datos antes de avanzar al formulario de empresa.
Route::post('/registro/continuar', function (Request $request) {

    $datos = $request->validate([
        'correo' => ['required', 'email', 'max:255', 'unique:empresas,correo'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ], [
        'correo.unique' => 'Este correo electrónico ya está registrado.',
        'password.confirmed' => 'Las contraseñas no coinciden.',
        'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
    ]);

    if (!Recaptcha::verificar(
        $request->input('g-recaptcha-response'),
        'registro',
        $request->ip()
    )) {
        return back()
            ->withErrors([
                'captcha' => 'No se pudo completar la verificación de seguridad. Inténtalo nuevamente.'
            ])
            ->withInput($request->except([
                'password',
                'password_confirmation',
                'g-recaptcha-response'
            ]));
    }

    // Guardar temporalmente las credenciales.
    // La contraseña se almacena como hash, no como texto normal.
    session([
        'registro_empresa' => [
            'correo' => $datos['correo'],
            'password' => Hash::make($datos['password']),
        ],
        'registro_captcha_validado' => true,
    ]);

   return redirect()->route('datos.empresa');

})->name('registro.continuar');

// Finalizar registro o iniciar sesión.
Route::post('/sesion-demo', function (Request $request) {

    // REGISTRO DE EMPRESA
    if ($request->input('flow') === 'registro') {

        // Comprobar que el usuario completó los pasos anteriores.
        if (
            !session('registro_captcha_validado') ||
            !session('registro_empresa')
        ) {
            return redirect()->route('registro')
                ->withErrors([
                    'registro' => 'Debes completar nuevamente el registro.'
                ]);
        }

        // Validar los datos del formulario de empresa.
        $datos = $request->validate([
            'giro' => ['required', 'string', 'max:100'],
            'empleados' => ['required', 'string', 'max:50'],
            'empresa' => ['required', 'string', 'max:200'],
            'estado' => ['required', 'string', 'max:100'],
            'administracion' => ['required', 'string', 'max:50'],
        ]);

        // Recuperar las credenciales guardadas temporalmente.
        $credenciales = session('registro_empresa');

        // Comprobar nuevamente que el correo no esté registrado.
        if (DB::table('empresas')
            ->where('correo', $credenciales['correo'])
            ->exists()) {

            session()->forget([
                'registro_empresa',
                'registro_captcha_validado'
            ]);

            return redirect()->route('registro')
                ->withErrors([
                    'correo' => 'Este correo electrónico ya está registrado.'
                ]);
        }

        // Guardar la empresa en MySQL.
        $empresaId = DB::table('empresas')->insertGetId([
            'nombre' => $datos['empresa'],
            'empresa' => $datos['empresa'],

            'correo' => $credenciales['correo'],
            'password' => $credenciales['password'],
            'giro' => $datos['giro'],
            'empleados' => $datos['empleados'],
            'estado' => $datos['estado'],
            'administracion' => $datos['administracion'],

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Eliminar los datos temporales del registro.
        session()->forget([
            'registro_empresa',
            'registro_captcha_validado'
        ]);

        // Iniciar sesión con la empresa recién registrada.
        $request->session()->regenerate();

        session([
            'usuario_demo' => true,
            'empresa_id' => $empresaId,
        ]);

        return redirect()->route('perfil');
    }

    // INICIO DE SESIÓN

    // Validar los datos recibidos.
    $datos = $request->validate([
        'correo' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    // Verificar CAPTCHA.
    if (!Recaptcha::verificar(
        $request->input('g-recaptcha-response'),
        'login',
        $request->ip()
    )) {
        return back()
            ->withErrors([
                'captcha' => 'No se pudo completar la verificación de seguridad. Inténtalo nuevamente.'
            ])
            ->withInput($request->except([
                'password',
                'g-recaptcha-response'
            ]));
    }

    // Buscar la cuenta por correo.
    $empresa = DB::table('empresas')
        ->where('correo', $datos['correo'])
        ->first();

    // Comprobar que la cuenta existe y que la contraseña coincide.
    if (!$empresa || !Hash::check($datos['password'], $empresa->password)) {

        return back()
            ->withErrors([
                'login' => 'El correo electrónico o la contraseña son incorrectos.'
            ])
            ->withInput($request->except([
                'password',
                'g-recaptcha-response'
            ]));
    }

    // Iniciar sesión con la cuenta encontrada.
    $request->session()->regenerate();

    session([
        'usuario_demo' => true,
        'empresa_id' => $empresa->id,
    ]);

    return redirect()->route('perfil');

})->name('sesion.demo');


// ========================================
// CERRAR SESIÓN
// ========================================

Route::post('/cerrar-sesion', function (Request $request) {

    // Destruir completamente la sesión del usuario
    $request->session()->invalidate();

    // Generar un nuevo token de seguridad
    $request->session()->regenerateToken();

    return redirect()->route('inicio');

})->name('cerrar.sesion');


// ========================================
// PERFIL DE EMPRESA
// ========================================

Route::get('/perfil', function () {

    $empresaId = session('empresa_id');

    if (!$empresaId) {
        return redirect()->route('login');
    }

    $empresa = DB::table('empresas')
        ->where('id', $empresaId)
        ->first();

    if (!$empresa) {
        session()->forget(['usuario_demo', 'empresa_id']);

        return redirect()->route('login');
    }

    return view('perfil', compact('empresa'));

})->name('perfil');

// ========================================
// ACTUALIZAR INFORMACIÓN GENERAL
// ========================================

Route::post('/perfil/actualizar-general', function (Request $request) {

    $empresaId = session('empresa_id');

    if (!$empresaId) {
        return redirect()->route('login');
    }

    $datos = $request->validate([
        'correo' => [
            'required',
            'email',
            'max:255',
            'unique:empresas,correo,' . $empresaId,
        ],
        'nombre' => ['required', 'string', 'max:200'],
        'giro' => ['required', 'in:servicios,comercio,industrial'],
        'empleados' => ['required', 'string', 'max:50'],
        'estado' => ['required', 'string', 'max:100'],
    ]);

    DB::table('empresas')
        ->where('id', $empresaId)
        ->update([
            'correo' => $datos['correo'],
            'nombre' => $datos['nombre'],
            'empresa' => $datos['nombre'],
            'giro' => $datos['giro'],
            'empleados' => $datos['empleados'],
            'estado' => $datos['estado'],
            'updated_at' => now(),
        ]);

    return redirect()
        ->route('perfil')
        ->with('success', 'La información general se actualizó correctamente.');

})->name('perfil.actualizar.general');


// ========================================
// ACTUALIZAR INFORMACIÓN COMPLEMENTARIA
// ========================================

Route::post('/perfil/actualizar-complementaria', function (Request $request) {

    $empresaId = session('empresa_id');

    if (!$empresaId) {
        return redirect()->route('login');
    }

    $datos = $request->validate([
        'telefono' => ['nullable', 'string', 'max:30'],
        'sitio_web' => ['nullable', 'string', 'max:255'],
        'descripcion' => ['nullable', 'string', 'max:2000'],
    ]);

    DB::table('empresas')
        ->where('id', $empresaId)
        ->update([
            'telefono' => $datos['telefono'] ?? null,
            'sitio_web' => $datos['sitio_web'] ?? null,
            'descripcion' => $datos['descripcion'] ?? null,
            'updated_at' => now(),
        ]);

    return redirect()
        ->route('perfil')
        ->with('success', 'La información complementaria se actualizó correctamente.');

})->name('perfil.actualizar.complementaria');

// ========================================
// SOLUCIONES (CONECTADA A LA BASE DE DATOS)
// ========================================

Route::get('/soluciones', function () {

    $secciones = DB::table('cat_secciones')
        ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
        ->join('cat_vinculos', 'cat_secciones.id', '=', 'cat_vinculos.id_seccion')
        ->where('cat_secciones.status', 1)
        ->where('cat_secciones.tipo', 'servicio')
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

    $footer = obtenerFooter();

    return view('soluciones', compact('secciones', 'footer'));

})->name('soluciones');


// ========================================
// CONTACTO
// ========================================
//Esta hace la consulta
Route::get('/contacto', function () {

    $registroUbicacion = DB::table('cat_secciones')
        ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
        ->join('cat_vinculos', 'cat_secciones.id', '=', 'cat_vinculos.id_seccion')
        ->where('cat_secciones.tipo', 'ubicacion_contacto')
        ->where('cat_secciones.status', 1)
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->first();

    $ubicacion = null;

    if ($registroUbicacion) {
        $contenido = json_decode($registroUbicacion->contenido, true);

        $ubicacion = [
            'titulo' => $contenido['titulo'] ?? '',
            'direccion' => $contenido['direccion'] ?? '',
            'mapa' => $registroUbicacion->url,
        ];
    }

    $registroContacto = DB::table('cat_secciones')
        ->join('cat_contenido', 'cat_secciones.id', '=', 'cat_contenido.id_seccion')
        ->where('cat_secciones.tipo', 'contacto_inicio')
        ->where('cat_secciones.status', 1)
        ->select('cat_contenido.contenido')
        ->first();

    $contactoInicio = [
        'titulo' => '',
        'subtitulo' => '',
    ];

    if ($registroContacto) {
        $contenido = json_decode($registroContacto->contenido, true);

        $contactoInicio = [
            'titulo' => $contenido['titulo'] ?? '',
            'subtitulo' => $contenido['subtitulo'] ?? '',
        ];
    }

    $footer = obtenerFooter();

    return view('contacto', compact(
        'ubicacion',
        'contactoInicio',
        'footer'
    ));

})->name('contacto');

//Esta genera el formulario
Route::post('/contacto', function (Request $request) {

    $request->validate([
        'nombre' => ['required', 'string', 'max:120'],
        'correo' => ['required', 'email', 'max:255'],
        'mensaje' => ['required', 'string', 'max:3000'],
    ]);

    if (!Recaptcha::verificar($request->input('g-recaptcha-response'), 'contacto', $request->ip())) {
        return back()
            ->withErrors(['captcha' => 'No se pudo completar la verificación de seguridad. Inténtalo nuevamente.'])
            ->withInput($request->except('g-recaptcha-response'));
    }

    // El proyecto aún no tiene configurado un servicio de correo o almacenamiento
    // para recibir solicitudes; aquí se confirma únicamente la validación CAPTCHA.
    return back()->with('success', 'CAPTCHA verificado correctamente. El envío de mensajes aún no está conectado.');

})->name('contacto.enviar');

// Catálogo de servicios
Route::get('/servicios', function () {

    $servicios = obtenerServicios();

    // Si el usuario inició sesión
    if (session()->has('usuario_demo')) {
        return view('servicios', compact('servicios'));
    }

    // Si es visitante, mostrar los servicios de la página pública
    return redirect()->to(route('inicio') . '#servicios');

})->name('servicios');


// ========================================
// FORMULARIOS INDIVIDUALES DE SERVICIOS
// ========================================
Route::get('/servicios/desarrollo-software', function () {
    $solicitud = obtenerSolicitudServicio('solicitud_desarrollo');

    return view('servicios.desarrollo-software', compact('solicitud'));
})->name('servicios.desarrollo-software');

Route::get('/servicios/soluciones-web', function () {
    $solicitud = obtenerSolicitudServicio('solicitud_web');

    return view('servicios.soluciones-web', compact('solicitud'));
})->name('servicios.soluciones-web');


Route::get('/servicios/soporte-tecnologico', function () {
    $solicitud = obtenerSolicitudServicio('solicitud_soporte');

    return view('servicios.soporte-tecnologico', compact('solicitud'));
})->name('servicios.soporte-tecnologico');


Route::get('/servicios/ciberseguridad', function () {
    $solicitud = obtenerSolicitudServicio('solicitud_ciberseguridad');

    return view('servicios.ciberseguridad', compact('solicitud'));
})->name('servicios.ciberseguridad');


// ========================================
// NOSOTROS
// ========================================

Route::get('/nosotros', function () {

    $integrantes = DB::table('cat_secciones')
        ->join(
            'cat_contenido',
            'cat_secciones.id',
            '=',
            'cat_contenido.id_seccion'
        )
        ->join(
            'cat_vinculos',
            'cat_secciones.id',
            '=',
            'cat_vinculos.id_seccion'
        )
        ->where('cat_secciones.tipo', 'integrante')
        ->where('cat_secciones.status', 1)
        ->where('cat_vinculos.status', 1)
        ->select(
            'cat_secciones.id',
            'cat_secciones.nombre_seccion',
            'cat_contenido.contenido',
            'cat_vinculos.url'
        )
        ->get();

    foreach ($integrantes as $integrante) {

        $contenido = json_decode($integrante->contenido, true);

        $integrante->nombre = $contenido['nombre']
            ?? $integrante->nombre_seccion;

        $integrante->etiqueta = $contenido['etiqueta'] ?? 'LATI';

        $integrante->descripcion = $contenido['descripcion'] ?? '';

        $integrante->imagen = $integrante->url;
    }

    $footer = obtenerFooter();

    return view('nosotros', compact('integrantes', 'footer'));

})->name('nosotros');