<?php

use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Models\Medicine;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Medicine Route
    Route::resource('/medicine', MedicineController::class);

    // Export to PDF
    Route::get('/medicines/export-pdf', function () {
        $medicines = Medicine::all();
        $pdf = Pdf::loadView('medicine.pdf', compact('medicines'));
        return $pdf->download('medicines.pdf');
    })->name('medicine.export.pdf');
});

require __DIR__ . '/auth.php';
