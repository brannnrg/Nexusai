<?php

namespace App\Controllers;

use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Produk — Controller utama pengelolaan Katalog Paket API Token AI.
 *
 * Fitur:
 * - Semua user login: melihat daftar katalog, mencari, memfilter kategori, dan mengurutkan harga/stok.
 * - Khusus Admin (dilindungi RoleFilter): Tambah, Edit, Hapus (soft delete), upload foto, dan Export CSV.
 */
class Produk extends BaseController
{
    protected $helpers = ['form'];

    /** Direktori relatif di dalam folder `public/` tempat foto produk disimpan. */
    private const FOLDER_FOTO = 'uploads/produk_token/';

    /**
     * Aturan validasi server-side untuk form tambah & edit paket token AI.
     * Parameter `$id` diisi saat edit agar pengecekan `is_unique` mengabaikan baris produk sendiri.
     */
    private function aturan(?int $id = null): array
    {
        $pesan = [
            'required'              => '{field} wajib diisi.',
            'min_length'            => '{field} minimal {param} karakter.',
            'max_length'            => '{field} maksimal {param} karakter.',
            'is_unique'             => '{field} sudah dipakai, gunakan kode lain.',
            'is_not_unique'         => '{field} tidak valid.',
            'is_natural'            => '{field} harus berupa angka bulat 0 atau lebih.',
            'is_natural_no_zero'    => '{field} harus berupa angka bulat lebih dari 0.',
            'greater_than_equal_to' => '{field} minimal Rp 1.000.',
            'is_image'              => '{field} harus berupa gambar.',
            'mime_in'               => '{field} harus berformat JPG atau PNG.',
            'max_size'              => '{field} maksimal 1 MB.',
        ];

        $aturan = [
            'kode_token' => [
                'label'  => 'Kode token',
                'errors' => $pesan,
                'rules'  => 'required|min_length[3]|max_length[20]|'
                          . ($id ? "is_unique[produk_token.kode_token,id,{$id}]" : 'is_unique[produk_token.kode_token]'),
            ],
            'nama_paket' => [
                'label'  => 'Nama paket',
                'errors' => $pesan,
                'rules'  => 'required|min_length[3]|max_length[150]',
            ],
            'kategori_id' => [
                'label'  => 'Kategori / Provider AI',
                'errors' => $pesan,
                'rules'  => 'required|is_not_unique[kategori_token.id]',
            ],
            'kuota_token' => [
                'label'  => 'Kuota token',
                'errors' => $pesan,
                'rules'  => 'required|min_length[3]|max_length[60]',
            ],
            'harga' => [
                'label'  => 'Harga',
                'errors' => $pesan,
                'rules'  => 'required|is_natural_no_zero|greater_than_equal_to[1000]',
            ],
            'stok' => [
                'label'  => 'Stok lisensi',
                'errors' => $pesan,
                'rules'  => 'required|is_natural',
            ],
        ];

        // Foto bersifat opsional: aturan validasi gambar hanya dipasang bila user memilih file
        $file = $this->request->getFile('foto');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $aturan['foto'] = [
                'label'  => 'Foto',
                'errors' => $pesan,
                'rules'  => 'is_image[foto]'
                          . '|mime_in[foto,image/jpg,image/jpeg,image/png]'
                          . '|max_size[foto,1024]',
            ];
        }

        return $aturan;
    }

    /**
     * Memindahkan file gambar hasil upload ke `public/uploads/produk_token/` dengan nama acak
     * agar tidak terjadi bentrok nama file maupun celah path traversal.
     */
    private function simpanFoto(): ?string
    {
        $file = $this->request->getFile('foto');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if (! is_dir(FCPATH . self::FOLDER_FOTO)) {
            mkdir(FCPATH . self::FOLDER_FOTO, 0775, true);
        }

        $nama = $file->getRandomName();
        $file->move(FCPATH . self::FOLDER_FOTO, $nama);

        return $nama;
    }

    /** Logo bawaan provider AI yang dipakai bersama oleh banyak produk (jangan dihapus dari disk). */
    private const LOGO_BAWAAN = [
        'claude.svg',
        'gemini.svg',
        'openai.svg',
        'kimi.svg',
        'deepseek.svg',
        'qwen.svg',
    ];

    /** Menghapus file foto lama dari disk saat foto produk diganti, kecuali logo bawaan/bersama. */
    private function hapusFile(?string $nama, ?int $kecualiId = null): void
    {
        if (! $nama || in_array($nama, self::LOGO_BAWAAN, true)) {
            return;
        }

        $query = (new ProdukTokenModel())->withDeleted()->where('foto', $nama);
        if ($kecualiId !== null) {
            $query->where('id !=', $kecualiId);
        }
        if ($query->countAllResults() > 0) {
            return;
        }

        if (is_file(FCPATH . self::FOLDER_FOTO . $nama)) {
            unlink(FCPATH . self::FOLDER_FOTO . $nama);
        }
    }

    /** Menampilkan halaman tabel katalog produk dengan pencarian, filter kategori, sort, & pagination. */
    public function index()
    {
        $model      = new ProdukTokenModel();
        $keyword    = $this->request->getGet('q');
        $kategoriId = (int) $this->request->getGet('kategori');
        $sort       = (string) $this->request->getGet('sort');

        return view('produk/index', [
            'title'      => 'Katalog API Token AI - NexusAI Token Store',
            'produk'     => $model->daftar($keyword, $kategoriId ?: null, 8, $sort ?: null),
            'pager'      => $model->pager,
            'keyword'    => $keyword,
            'kategoriId' => $kategoriId,
            'sort'       => $sort,
            'kategori'   => (new KategoriTokenModel())->findAll(),
        ]);
    }

    /** Mengekspor seluruh data katalog paket token ke file CSV (khusus Admin). */
    public function exportCsv()
    {
        $rows = (new ProdukTokenModel())->semuaDenganKategori();

        // Tulis CSV ke stream memori sementara lalu kirim sebagai response unduhan
        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, ['Kode Token', 'Nama Paket', 'Provider', 'Kategori', 'Kuota Token', 'Harga (IDR)', 'Stok']);
        foreach ($rows as $r) {
            fputcsv($fh, [
                $r['kode_token'],
                $r['nama_paket'],
                $r['provider'],
                $r['nama_kategori'],
                $r['kuota_token'],
                $r['harga'],
                $r['stok'],
            ]);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="katalog-token-ai-' . date('Ymd') . '.csv"')
            ->setBody((string) $csv);
    }

    /** Menampilkan form tambah paket token baru (khusus Admin). */
    public function tambah()
    {
        return view('produk/form', [
            'title'    => 'Tambah Paket API Token',
            'aksi'     => site_url('produk/simpan'),
            'kategori' => (new KategoriTokenModel())->findAll(),
        ]);
    }

    /** Memvalidasi input dan menyimpan paket token baru ke database. */
    public function simpan()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Ambil hanya field yang diizinkan (explicit whitelist)
        $data = $this->request->getPost([
            'kode_token',
            'nama_paket',
            'kategori_id',
            'kuota_token',
            'harga',
            'stok',
        ]);
        $data['foto'] = $this->simpanFoto();

        (new ProdukTokenModel())->insert($data);

        return redirect()->to('/produk')
            ->with('success', 'Paket API Token berhasil ditambahkan.');
    }

    /** Menampilkan form edit paket token berdasarkan ID (404 jika tidak ditemukan). */
    public function edit($id)
    {
        $part = (new ProdukTokenModel())->find($id);
        if (! $part) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('produk/form', [
            'title'    => 'Edit Paket API Token',
            'aksi'     => site_url('produk/update/' . $id),
            'produk'   => $part,
            'kategori' => (new KategoriTokenModel())->findAll(),
        ]);
    }

    /** Memvalidasi dan memperbarui data paket token; mengganti foto lama bila ada upload baru. */
    public function update($id)
    {
        $model  = new ProdukTokenModel();
        $produk = $model->find($id);
        if (! $produk) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->validate($this->aturan((int) $id))) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost([
            'kode_token',
            'nama_paket',
            'kategori_id',
            'kuota_token',
            'harga',
            'stok',
        ]);

        // Jika Admin mengunggah foto baru, hapus file lama (jika bukan logo bawaan/bersama)
        $fotoBaru = $this->simpanFoto();
        if ($fotoBaru !== null) {
            $this->hapusFile($produk['foto'] ?? null, (int) $id);
            $data['foto'] = $fotoBaru;
        }

        $model->update($id, $data);

        return redirect()->to('/produk')
            ->with('success', 'Paket API Token berhasil diperbarui.');
    }

    /** Menghapus paket token secara soft-delete (mengisi `deleted_at` agar riwayat pesanan tetap utuh). */
    public function hapus($id)
    {
        $model  = new ProdukTokenModel();
        $produk = $model->find($id);
        if (! $produk) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);

        return redirect()->to('/produk')
            ->with('success', 'Paket API Token berhasil dihapus.');
    }
}
