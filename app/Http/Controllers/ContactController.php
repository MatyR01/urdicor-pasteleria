<?php

/**
 * ContactController
 * 
 * Un controlador simple para manejar la página de contacto.
 * Las páginas estáticas también necesitan controladores si queremos seguir
 * el patrón de diseño MVC (Modelo-Vista-Controlador) de Laravel.
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Solo muestra la vista de contacto
     */
    public function index()
    {
        /**
         * Retorna resources/views/contact.blade.php
         * No enviamos variables porque la información está escrita directamente
         * en el HTML/Blade de la página.
         */
        return view('contact');
    }
}
