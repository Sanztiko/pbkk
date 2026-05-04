<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nama',
        'nim',
        'jenis_kelamin',
        'tgl_lahir',
        'tempat_lahir',
        'program_studi'
    ];

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi');
    }

    protected function jenisKelamin(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value === 'L' ? 'Laki-laki' : 'Perempuan',
        );
    }
}
