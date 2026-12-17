<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\FirestoreDocumentStore;
use App\Services\FirestoreMirror;
use App\Services\NeocitiesStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class NeocitiesImageSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.neocities.site_url' => 'https://felix123.neocities.org/']);
    }

    public function test_a_neocities_path_and_its_full_url_render_as_the_application_image_proxy(): void
    {
        $files = app(NeocitiesStorage::class);
        $url = route('files.public', ['path' => 'products/test-image.jpg']);

        $this->assertSame($url, $files->publicUrl('products/test-image.jpg'));
        $this->assertSame($url, $files->publicUrl('https://felix123.neocities.org/products/test-image.jpg'));
        $this->assertSame($url, $files->publicUrl($url));
        $this->assertNull($files->publicUrl('https://example.com/test-image.jpg'));
        $this->assertNull($files->publicUrl('private/payment-proofs/test-image.jpg'));
    }

    public function test_firestore_image_paths_are_replaced_with_public_neocities_urls(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Neocities image test',
            'price' => 10,
            'stock' => 1,
            'image_path' => 'products/test-image.jpg',
            'is_active' => true,
        ]);

        $store = Mockery::mock(FirestoreDocumentStore::class);
        $store->shouldReceive('isEnabled')->once()->andReturn(true);
        $store->shouldReceive('setField')
            ->once()
            ->with('products', (string) $product->id, 'image_path', route('files.public', ['path' => 'products/test-image.jpg']));

        (new FirestoreMirror($store, app(NeocitiesStorage::class)))->syncPublicImageUrls();
    }
}
