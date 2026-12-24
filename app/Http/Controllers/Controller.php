<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    // Kata kunci pencarian. Nilai selain teks (misalnya ?q[]=a) diabaikan.
    protected function kataKunci(Request $request): string
    {
        $q = $request->query('q');

        return is_string($q) ? mb_substr(trim($q), 0, 100) : '';
    }
}
