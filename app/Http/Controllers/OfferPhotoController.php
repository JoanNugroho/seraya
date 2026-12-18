<?php

namespace App\Http\Controllers;

use App\Models\MaterialOfferImage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyajikan foto penawaran yang tersimpan di database.
 * Isi foto untuk satu id tidak pernah berubah (ganti foto = baris baru), jadi aman di-cache lama.
 */
class OfferPhotoController extends Controller
{
    public function __invoke(MaterialOfferImage $image): Response
    {
        abort_if($image->mime === null || $image->content === null, 404);

        return response(base64_decode($image->content), 200, [
            'Content-Type' => $image->mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
