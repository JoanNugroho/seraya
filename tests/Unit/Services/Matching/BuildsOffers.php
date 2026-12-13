<?php

namespace Tests\Unit\Services\Matching;

use App\DTOs\Matching\ScoredOffer;
use App\Enums\MaterialCondition;
use App\Enums\OfferStatus;
use App\Enums\Thickness;
use App\Enums\Unit;
use App\Enums\UserStatus;
use App\Models\MaterialOffer;
use App\Models\User;

/**
 * Membuat penawaran di memori (tanpa database) untuk unit test matching.
 * Default: jeans (kategori 1) tebal, baik, biru polos, 100×90 cm, Rp20.000/kg, Surakarta.
 */
trait BuildsOffers
{
    protected function offer(int $id, float $quantity, array $attrs = [], int $providerId = 0, UserStatus $providerStatus = UserStatus::Active): MaterialOffer
    {
        $offer = new MaterialOffer;
        $offer->forceFill(array_merge([
            'id' => $id,
            'provider_id' => $providerId ?: $id,
            'category_id' => 1,
            'title' => "Penawaran {$id}",
            'thickness' => Thickness::Tebal,
            'length' => 100,
            'width' => 90,
            'quantity_available' => $quantity,
            'unit' => Unit::Kg,
            'condition' => MaterialCondition::Baik,
            'color' => 'biru',
            'pattern' => 'polos',
            'price' => 20000,
            'location' => 'Surakarta',
            'status' => OfferStatus::Active,
        ], $attrs));

        $provider = new User;
        $provider->forceFill(['id' => $offer->provider_id, 'name' => "Penyedia {$offer->provider_id}", 'status' => $providerStatus]);
        $offer->setRelation('provider', $provider);

        return $offer;
    }

    protected function scored(MaterialOffer $offer, float $score = 100): ScoredOffer
    {
        return new ScoredOffer($offer, $score, [], []);
    }
}
