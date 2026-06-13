<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TernakController;
use App\Http\Controllers\Api\PeternakController;
use App\Http\Controllers\Api\TandaPusarController;
use App\Http\Controllers\Api\TandaTelingaController;

// ─── Ternak — Public (read only) ──────────────────────────────
Route::get('ternak',                         [TernakController::class, 'get']);
Route::get('ternak/populasi/{tahun}',        [TernakController::class, 'populasi']);
Route::get('ternak/get_ternak/{string}',     [TernakController::class, 'get_ternak']);
Route::get('ternak/get_ternak2/{string}',    [TernakController::class, 'get_ternak2']);
Route::get('ternak/row_ternak/{id}',         [TernakController::class, 'row_ternak']);

// ─── Ternak — Protected (butuh X-User-Id + X-Pass-Id) ─────────
Route::middleware('api.auth.sha1')->group(function () {
    Route::post('ternak',                        [TernakController::class, 'store']);
    Route::put('ternak/{id}',                    [TernakController::class, 'update']);
    Route::delete('ternak/{id}',                 [TernakController::class, 'destroy']);
    Route::post('ternak/update_ternak/{id}',     [TernakController::class, 'update_ternak']);
});

// ─── Peternak — Public (read only) ────────────────────────────
Route::get('peternak/populasi/{tahun}',      [PeternakController::class, 'populasi']);
Route::get('peternak/search/{keyword}',      [PeternakController::class, 'search']); // ⚠️ sebelum /{id}
Route::get('peternak',                       [PeternakController::class, 'index']);
Route::get('peternak/{id}',                  [PeternakController::class, 'show']);

// ─── Tanda Pusar — Public ──────────────────────────────────────
Route::get('tanda-pusar',                    [TandaPusarController::class, 'index']);
Route::get('tanda-pusar/search/{keyword}',   [TandaPusarController::class, 'search']); // ⚠️ sebelum /{id}
Route::get('tanda-pusar/{regternak_id}',     [TandaPusarController::class, 'show']);

// ─── Tanda Pusar — Protected (auth SHA1) ──────────────────────
Route::middleware('api.auth.sha1')->group(function () {
    Route::post('tanda-pusar',               [TandaPusarController::class, 'store']);
    Route::put('tanda-pusar/{id}',           [TandaPusarController::class, 'update']);
    Route::delete('tanda-pusar/{id}',        [TandaPusarController::class, 'destroy']);
});

// ─── Tanda Telinga — Public ────────────────────────────────────
Route::get('tanda-telinga',                  [TandaTelingaController::class, 'index']);
Route::get('tanda-telinga/search/{keyword}', [TandaTelingaController::class, 'search']); // ⚠️ sebelum /{id}
Route::get('tanda-telinga/{regternak_id}',   [TandaTelingaController::class, 'show']);

// ─── Tanda Telinga — Protected (auth SHA1) ────────────────────
Route::middleware('api.auth.sha1')->group(function () {
    Route::post('tanda-telinga',             [TandaTelingaController::class, 'store']);
    Route::put('tanda-telinga/{regternak_id}',    [TandaTelingaController::class, 'update']);
    Route::delete('tanda-telinga/{regternak_id}', [TandaTelingaController::class, 'destroy']);
});

// ─── Peternak — Protected (butuh X-User-Id + X-Pass-Id) ───────
Route::middleware('api.auth.sha1')->group(function () {
    Route::post('peternak',                      [PeternakController::class, 'store']);
    Route::put('peternak/{id}',                  [PeternakController::class, 'update']);
    Route::delete('peternak/{id}',               [PeternakController::class, 'destroy']);
});

// ─── Sanctum (opsional) ───────────────────────────────────────
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});