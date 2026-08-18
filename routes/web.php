<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// Redirection de la page d'accueil vers la liste des contacts
Route::redirect('/', '/contacts');

// Génération de toutes les routes CRUD pour la ressource Contact
Route::resource('contacts', ContactController::class);