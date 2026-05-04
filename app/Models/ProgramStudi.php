<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class ProgramStudi extends Model
{
    protected $table = 'program_studi';

    protected $fillable = ['nama_prodi', 'fakultas'];

    protected function fakultas(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => Str::title($value),
        );
    }
}
