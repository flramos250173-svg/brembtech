<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_public_uploads_use_laravels_local_storage_link(): void
    {
        $disk = Storage::disk('public');

        $this->assertSame(
            storage_path('app/public/products/example.jpg'),
            $disk->path('products/example.jpg')
        );
        $this->assertStringEndsWith('/storage/products/example.jpg', $disk->url('products/example.jpg'));
    }
}
