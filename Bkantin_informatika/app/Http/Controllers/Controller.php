<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Kantin Informatika API Documentation",
    description: "Dokumentasi API untuk aplikasi Kantin Informatika (Laravel Backend)",
    contact: new OA\Contact(email: "admin@kantin-informatika.local")
)]
#[OA\Server(
    url: "/",
    description: "API Server Saat Ini"
)]
abstract class Controller
{
    //
}
