<?php

namespace App\Database\Seeds;

use App\Models\KategoriTokenModel;
use CodeIgniter\Database\Seeder;

class KategoriTokenSeeder extends Seeder
{
    public function run()
    {
        $model = new KategoriTokenModel();

        $kategori = [
            [
                'nama_kategori' => 'Anthropic Claude (Fable & 5.5 Series)',
                'provider'      => 'Anthropic',
            ],
            [
                'nama_kategori' => 'Google Gemini 4 Series',
                'provider'      => 'Google DeepMind',
            ],
            [
                'nama_kategori' => 'OpenAI GPT-6 Series',
                'provider'      => 'OpenAI',
            ],
            [
                'nama_kategori' => 'Moonshot Kimi K3 Series',
                'provider'      => 'Moonshot AI',
            ],
            [
                'nama_kategori' => 'DeepSeek V4.1 & Qwen4 Open-Weights',
                'provider'      => 'DeepSeek / Alibaba',
            ],
        ];

        foreach ($kategori as $k) {
            $model->insert($k);
        }
    }
}
