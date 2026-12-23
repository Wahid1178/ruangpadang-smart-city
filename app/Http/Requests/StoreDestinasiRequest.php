<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validasi FR-12: data destinasi + foto JPG/PNG maks 2 MB (dipakai Admin & Pengelola). */
class StoreDestinasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'pengelola'], true);
    }

    public function rules(): array
    {
        $baru = ! $this->route('destinasi') && ! $this->route('wisata');

        return [
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:30'],
            'alamat' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'jam_operasional' => ['nullable', 'string', 'max:100'],
            'harga_tiket' => ['nullable', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:100'],
            'foto' => [$baru ? 'required' : 'nullable', 'array', 'max:8'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'hapus_foto' => ['nullable', 'array'],
            'hapus_foto.*' => ['integer'],
            'sampul_id' => ['nullable', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return ['kategori_id' => 'kategori', 'foto.*' => 'foto', 'latitude' => 'titik lokasi', 'longitude' => 'titik lokasi'];
    }
}
