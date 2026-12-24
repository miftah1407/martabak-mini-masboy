<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['nama_menu', 'deskripsi', 'gambar', 'harga', 'stok'];
    protected $casts = ['harga' => 'integer', 'stok' => 'integer'];

    public const FOLDER_GAMBAR = 'uploads/menu';

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset(self::FOLDER_GAMBAR . '/' . $this->gambar) : null;
    }

    public function hapusFileGambar(): void
    {
        if ($this->gambar) {
            @unlink(public_path(self::FOLDER_GAMBAR . '/' . $this->gambar));
        }
    }
}