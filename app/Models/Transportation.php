<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transportation extends Model
{
    use HasFactory;

    // Menentukan nama tabel jika tidak sesuai dengan nama model (default plural)
    protected $table = 'transportations';

    // Tentukan kolom yang dapat diisi (mass assignment)
    protected $fillable = [
        'name',
        'type',
        'capacity',
    ];

    // Tentukan kolom yang tidak bisa diisi
    protected $guarded = [];

    // Jika Anda ingin menambahkan relasi dengan tabel lain (misalnya kendaraan lainnya)
    // public function kendaraanLain()
    // {
    //     return $this->hasMany(Kendaraan::class);
    // }
}
