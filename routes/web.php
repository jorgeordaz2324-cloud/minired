<?php
use App\Http\Controllers\Api\SpaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Rutas web de MiniRed
|--------------------------------------------------------------------------
| Todas las rutas aquí reciben el middleware "web" (sesión, cookies, CSRF).
*/

// --- Página de inicio -------------------------------------------------
// El muro (lista de posts) es la portada de la app.
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- Autenticación ----------------------------------------------------
// En un proyecto real estas rutas las aporta un starter kit (Breeze/Jetstream).
// Aquí solo dejamos un recordatorio de dónde vivirían.
require __DIR__ . '/auth.php';

// --- Perfil público de usuario ---------------------------------------
// Binding por columna "name": /users/ana carga el User con name = ana.
Route::get('/users/{user:name}', [ProfileController::class, 'show'])
    ->name('profile.show');

/*
| A partir de aquí, TODO requiere estar autenticado.
| Agrupamos con middleware "auth" para no repetirlo en cada ruta.
*/
Route::middleware('auth')->group(function () {

    // --- CRUD de publicaciones (las 7 rutas de recurso) --------------
    // Genera: posts.index, create, store, show, edit, update, destroy.
    Route::resource('posts', PostController::class)
        ->except(['edit', 'update', 'destroy']);

    // Editar y borrar: ADEMÁS de estar logueado, hay que ser el DUEÑO.
    // Encadenamos 'auth' (del grupo) + 'owner'.
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
        ->middleware('owner')->name('posts.edit');

    Route::put('/posts/{post}', [PostController::class, 'update'])
        ->middleware('owner')->name('posts.update');

    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->middleware('owner')->name('posts.destroy');

    // --- Comentarios: solo crear y borrar ---------------------------
    // Van anidados bajo un post: /posts/{post}/comments
    Route::prefix('posts/{post}')
        ->name('posts.')
        ->controller(CommentController::class)
        ->group(function () {
            Route::post('/comments', 'store')->name('comments.store');
        });

    // Borrar un comentario por su propio id.
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // --- Likes: dar y quitar "me gusta" a un post -------------------
    Route::post('/posts/{post}/like', [LikeController::class, 'store'])
        ->name('posts.like');
    Route::delete('/posts/{post}/like', [LikeController::class, 'destroy'])
        ->name('posts.unlike');

    // --- Seguir / dejar de seguir usuarios --------------------------
    // FollowController es un Single Action Controller (ver Guía 02).
    Route::post('/users/{user}/follow', FollowController::class)
        ->name('users.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])
        ->name('users.unfollow');
    // --- Guía 08: archivos ---------------------------------------------
    // Descarga de la imagen del post.
    Route::get('/posts/{post}/descargar',
        [PostController::class, 'descargarImagenPost'])->name('posts.descargar');

    // Avatar: formulario (vista de la guía 08 mostrada con Route::view, Guía 01 §3.2)
    Route::view('/profile/edit', 'profile.edit')->name('profile.edit');

    // Avatar: procesar la subida.
    Route::put('/perfil/avatar', [ProfileController::class, 'updateAvatar'])
         ->name('profile.avatar');

});

Route::middleware('auth')->group(function () {
    Route::get('/app/{any?}', function () {
        $u = auth()->user();
        return view('spa', ['user' => ['data' => [
            'id' => $u->id,
            'name' => $u->name,
            'avatar_url' => $u->avatar ? asset('storage/'.$u->avatar) : null,
        ]]]);
    })->where('any', '.*');

    Route::prefix('api')->controller(SpaController::class)->group(function () {
        Route::get('/feed', 'feed');
        Route::get('/posts/{post}', 'show');
        Route::post('/posts', 'store');
        Route::delete('/posts/{post}', 'destroy')->middleware('owner');
        Route::post('/posts/{post}/like', 'like');
        Route::delete('/posts/{post}/like', 'unlike');
        Route::post('/posts/{post}/comments', 'comment');
        Route::delete('/comments/{comment}', 'uncomment');
        Route::get('/users/{user}', 'profile');
        Route::post('/users/{user}/follow', 'follow');
        Route::delete('/users/{user}/follow', 'unfollow');
    });
});