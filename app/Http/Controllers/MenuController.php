<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_menu'    => 'required|string|max:100',
            'deskripsi'    => 'nullable|string|max:255',
            'harga'        => 'required|integer|min:0',
            'stok'         => 'required|integer|min:0',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_gambar' => 'nullable|boolean',
        ];
    }

    private function simpanGambar(UploadedFile $file): string
    {
        $nama = Str::uuid() . '.' . $file->extension();
        $file->move(public_path(Menu::FOLDER_GAMBAR), $nama);
        return $nama;
    }

    public function index()
    {
        return view('staff.menu', ['menus' => Menu::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        }

        Menu::create($data);
        return back()->with('ok', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules());
        $hapus = (bool) ($data['hapus_gambar'] ?? false);
        unset($data['hapus_gambar'], $data['gambar']);

        if ($request->hasFile('gambar')) {
            $menu->hapusFileGambar();
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } elseif ($hapus) {
            $menu->hapusFileGambar();
            $data['gambar'] = null;
        }

        $menu->update($data);
        return back()->with('ok', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->hapusFileGambar();
        $menu->delete();
        return back()->with('ok', 'Menu dihapus.');
    }
}