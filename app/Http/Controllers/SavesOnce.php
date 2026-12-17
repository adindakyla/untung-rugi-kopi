<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\UniqueConstraintViolationException;

trait SavesOnce
{
    protected function saveOnce(Closure $save)
    {
        try {
            $save();
        } catch (UniqueConstraintViolationException) {
            return back()->with('ok', 'Formulir ini sudah pernah tersimpan, tidak digandakan.');
        }

        return back()->with('ok', 'Data tersimpan.');
    }
}