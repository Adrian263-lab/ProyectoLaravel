<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function crearContacto(Request $request)
    {
        $contacto=new Contacto();
        $contacto->nombre="Pepito Grillo";
        $contacto->email = "pgrillo@ua.es";
        $contacto->save();
        return redirect('/');
    }
}
