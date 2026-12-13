<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\Matching\BundleAllocation;
use App\DTOs\Matching\BundleCandidate;
use App\Enums\Unit;
use App\Services\Matching\BundleRanker;
use App\Services\Matching\MatchingResultFormatter;
use Tests\TestCase;

class MatchingResultFormatterTest extends TestCase
{
    use BuildsOffers;

    public function test_paket_sebagian_diberi_peringatan_dan_ringkasan_jelas(): void
    {
        $bundle = new BundleCandidate([
            new BundleAllocation($this->scored($this->offer(1, 5)), 5),
            new BundleAllocation($this->scored($this->offer(2, 4)), 4),
        ], 'kecocokan');
        [$ranked] = (new BundleRanker(config('matching')))->rank([$bundle], 10, null);

        $text = (new MatchingResultFormatter)->formatBundle($ranked, 10, Unit::Kg);

        $this->assertSame('Memenuhi 9 dari 10 kg (90%) dari 2 penyedia.', $text['ringkasan']);
        $this->assertContains('Kurang 1 kg dari kebutuhan. Ini pemenuhan sebagian.', $text['peringatan']);
        $this->assertNotEmpty($text['alasan']);
    }

    public function test_paket_penuh_tanpa_peringatan_kekurangan(): void
    {
        $bundle = new BundleCandidate([new BundleAllocation($this->scored($this->offer(1, 12)), 7.5)], 'kecocokan');
        [$ranked] = (new BundleRanker(config('matching')))->rank([$bundle], 7.5, null);

        $text = (new MatchingResultFormatter)->formatBundle($ranked, 7.5, Unit::Meter);

        $this->assertSame('Memenuhi 7,5 dari 7,5 meter (100%) dari 1 penyedia.', $text['ringkasan']);
        $this->assertSame([], array_filter($text['peringatan'], fn ($p) => str_contains($p, 'Kurang')));
    }

    public function test_daftar_penolakan_terbaca(): void
    {
        $rejected = [['offer' => $this->offer(4, 10, ['title' => 'Katun tipis']), 'reasons' => ['Jenis tidak sesuai', 'Ketebalan tidak sesuai']]];

        $rows = (new MatchingResultFormatter)->formatRejected($rejected);

        $this->assertSame([[
            'offer_id' => 4, 'title' => 'Katun tipis', 'provider' => 'Penyedia 4', 'alasan' => 'Jenis tidak sesuai; Ketebalan tidak sesuai',
        ]], $rows);
    }
}
