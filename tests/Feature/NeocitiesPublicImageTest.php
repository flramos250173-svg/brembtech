<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NeocitiesPublicImageTest extends TestCase
{
    public function test_product_image_is_served_through_the_application(): void
    {
        config(['services.neocities.api_key' => 'test-neocities-api-key']);
        Http::fake([
            'https://neocities.org/api/download*' => Http::response('image-bytes', 200),
        ]);

        $this->get(route('files.public', ['path' => 'products/example.webp']))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp')
            ->assertHeader('Cache-Control', 'max-age=3600, public')
            ->assertSee('image-bytes');

        Http::assertSent(function ($request) {
            $url = parse_url($request->url());
            parse_str($url['query'] ?? '', $query);

            return $url['path'] === '/api/download'
                && $request->hasHeader('Authorization', 'Bearer test-neocities-api-key')
                && ($query['path'] ?? null) === 'products/example.webp';
        });
    }

    public function test_public_image_endpoint_rejects_private_and_traversal_paths(): void
    {
        Http::preventStrayRequests();

        $this->get(route('files.public', ['path' => 'private/payment-proofs/receipt.jpg']))
            ->assertNotFound();

        $this->get(route('files.public', ['path' => 'products/../private/receipt.jpg']))
            ->assertNotFound();
    }
}
