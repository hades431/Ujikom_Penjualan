<?php

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ProductTransaction;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cetak/{id}/print', function ($id) {
    $record = ProductTransaction::findOrFail($id);
    $pdf = Pdf::loadView('pdf.transaksi', compact('record'));
    return $pdf->download('transaction-'.$record->id.'.pdf');
})->name('cetak.print');