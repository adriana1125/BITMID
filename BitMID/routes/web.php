<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {

    $servicios = [
        [
            'icono' => '💻',
            'nombre' => 'Desarrollo de software',
            'descripcion' => 'Creamos sistemas personalizados para mejorar los procesos de tu empresa.'
        ],
        [
            'icono' => '🌐',
            'nombre' => 'Soluciones web',
            'descripcion' => 'Diseñamos páginas y aplicaciones web modernas, rápidas y adaptables.'
        ],
        [
            'icono' => '⚙️',
            'nombre' => 'Soporte tecnológico',
            'descripcion' => 'Te ayudamos a mantener y mejorar la infraestructura tecnológica.'
        ],
        [
            'icono' => '🔒',
            'nombre' => 'Ciberseguridad',
            'descripcion' => 'Protegemos la información y los sistemas de tu empresa.'
        ]
    ];

    return view('inicio', compact('servicios'));

})->name('inicio');


Route::get('/login', function () {
    return view('login');
})->name('login');


Route::get('/recuperar-password', function () {
    return view('recuperar-password');
})->name('password.request');


Route::post('/recuperar-password', function () {
    return back()->with('success', 'Se ha enviado un enlace de recuperación.');
})->name('password.email');


Route::get('/dashboard-consultor', function () {
    return view('dashboard-consultor');
});


Route::get('/registro', function () {
    return view('registro');
});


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


Route::get('/perfil', function () {
    return view('perfil');
});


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

    dd($secciones);

    return view('soluciones', compact('secciones'));

})->name('soluciones');