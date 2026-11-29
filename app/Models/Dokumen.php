<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Dokumen extends Model
{
    protected $fillable = [
        'nama_asli',
        'nama_file',
        'path_file',
        'ukuran'
    ];
}
