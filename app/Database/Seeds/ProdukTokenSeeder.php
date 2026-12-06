<?php

namespace App\Database\Seeds;

use App\Models\KategoriTokenModel;
use App\Models\ProdukTokenModel;
use CodeIgniter\Database\Seeder;

class ProdukTokenSeeder extends Seeder
{
    public function run()
    {
        $kategoriRows = (new KategoriTokenModel())->findAll();
        $katByName = [];
        foreach ($kategoriRows as $row) {
            $katByName[$row['nama_kategori']] = (int) $row['id'];
        }

        $claude   = $katByName['Anthropic Claude (Fable & 5.5 Series)'] ?? 1;
        $gemini   = $katByName['Google Gemini 4 Series'] ?? 2;
        $openai   = $katByName['OpenAI GPT-6 Series'] ?? 3;
        $kimi     = $katByName['Moonshot Kimi K3 Series'] ?? 4;
        $deepseek = $katByName['DeepSeek V4.1 & Qwen4 Open-Weights'] ?? 5;

        $produk = [
            [
                'kategori_id' => $claude,
                'kode_token'  => 'CLD-FBL52-MAX',
                'nama_paket'  => 'Claude Fable 5.2 (Max) - Rank #1 Agent Code',
                'kuota_token' => '1.000.000 Token API',
                'harga'       => 385000,
                'stok'        => 12,
                'foto'        => 'claude.svg',
            ],
            [
                'kategori_id' => $claude,
                'kode_token'  => 'CLD-OP55-MAX',
                'nama_paket'  => 'Claude Opus 5.5 (Max) Agentic Coding',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 340000,
                'stok'        => 3,
                'foto'        => 'claude.svg',
            ],
            [
                'kategori_id' => $claude,
                'kode_token'  => 'CLD-SN55-HGH',
                'nama_paket'  => 'Claude Sonnet 5.5 (High) WebDev',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 225000,
                'stok'        => 24,
                'foto'        => 'claude.svg',
            ],
            [
                'kategori_id' => $gemini,
                'kode_token'  => 'GMN-4CRB-MAX',
                'nama_paket'  => 'Gemini 4 Carbon (Max) Code Agent',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 310000,
                'stok'        => 15,
                'foto'        => 'gemini.svg',
            ],
            [
                'kategori_id' => $gemini,
                'kode_token'  => 'GMN-4NEO-HGH',
                'nama_paket'  => 'Gemini 4 Neon (High) Multi-Step Agent',
                'kuota_token' => '3.000.000 Token API',
                'harga'       => 260000,
                'stok'        => 4,
                'foto'        => 'gemini.svg',
            ],
            [
                'kategori_id' => $gemini,
                'kode_token'  => 'GMN-4HYD-5M',
                'nama_paket'  => 'Gemini 4 Hydrogen Fast Execution',
                'kuota_token' => '5.000.000 Token API',
                'harga'       => 120000,
                'stok'        => 30,
                'foto'        => 'gemini.svg',
            ],
            [
                'kategori_id' => $openai,
                'kode_token'  => 'GPT-62AST-2M',
                'nama_paket'  => 'GPT-6.2 Astra Frontier Coding Agent',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 330000,
                'stok'        => 18,
                'foto'        => 'openai.svg',
            ],
            [
                'kategori_id' => $openai,
                'kode_token'  => 'GPT-62SOL-2M',
                'nama_paket'  => 'GPT-6.2 Sol High-Alignment Agent',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 295000,
                'stok'        => 14,
                'foto'        => 'openai.svg',
            ],
            [
                'kategori_id' => $openai,
                'kode_token'  => 'GPT-61TER-5M',
                'nama_paket'  => 'GPT-6.1 Terra Daily Driver Agent',
                'kuota_token' => '5.000.000 Token API',
                'harga'       => 175000,
                'stok'        => 25,
                'foto'        => 'openai.svg',
            ],
            [
                'kategori_id' => $kimi,
                'kode_token'  => 'KMI-K31P-MAX',
                'nama_paket'  => 'Kimi K3.1 Pro (Max) Agent & Terminal',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 185000,
                'stok'        => 2,
                'foto'        => 'kimi.svg',
            ],
            [
                'kategori_id' => $kimi,
                'kode_token'  => 'KMI-K31P-5M',
                'nama_paket'  => 'Kimi K3.1 Pro Repository Navigation',
                'kuota_token' => '5.000.000 Token API',
                'harga'       => 390000,
                'stok'        => 10,
                'foto'        => 'kimi.svg',
            ],
            [
                'kategori_id' => $kimi,
                'kode_token'  => 'KMI-K3-HGH',
                'nama_paket'  => 'Kimi K3 (High) Tool-Use Agent',
                'kuota_token' => '3.000.000 Token API',
                'harga'       => 145000,
                'stok'        => 22,
                'foto'        => 'kimi.svg',
            ],
            [
                'kategori_id' => $deepseek,
                'kode_token'  => 'DSK-V41-MAX',
                'nama_paket'  => 'DeepSeek-V4.1 (Max) Agentic Code',
                'kuota_token' => '2.000.000 Token API',
                'harga'       => 95000,
                'stok'        => 28,
                'foto'        => 'deepseek.svg',
            ],
            [
                'kategori_id' => $deepseek,
                'kode_token'  => 'DSK-V41-FLS',
                'nama_paket'  => 'DeepSeek-V4.1-Flash Pareto Frontier',
                'kuota_token' => '5.000.000 Token API',
                'harga'       => 65000,
                'stok'        => 40,
                'foto'        => 'deepseek.svg',
            ],
            [
                'kategori_id' => $deepseek,
                'kode_token'  => 'QWN-4MAX-3M',
                'nama_paket'  => 'Qwen4-Max Open-Weight Coding Agent',
                'kuota_token' => '3.000.000 Token API',
                'harga'       => 110000,
                'stok'        => 3,
                'foto'        => 'qwen.svg',
            ],
        ];

        $model = new ProdukTokenModel();
        foreach ($produk as $p) {
            $model->insert($p);
        }
    }
}
