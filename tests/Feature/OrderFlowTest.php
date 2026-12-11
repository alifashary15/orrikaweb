<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use App\Services\ImageStore;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_commission_flow(): void
    {
        $this->mock(ImageStore::class, function ($m) {
            $m->shouldReceive('put')->andReturn(['url' => 'https://res.cloudinary.com/demo/image/upload/orrika/test.png', 'public_id' => 'orrika/test']);
        });

        $artist = User::factory()->create(['role' => 'artist', 'username' => 'art1']);
        $client = User::factory()->create(['role' => 'client', 'username' => 'cli1']);
        $service = Service::create([
            'user_id' => $artist->id, 'title' => 'Half body', 'category' => 'Half body',
            'description' => 'Deskripsi', 'price' => 350000, 'delivery_days' => 5, 'max_revisions' => 2,
        ]);

        // client memesan
        $this->actingAs($client)->post(route('orders.store', $service), [
            'brief' => 'Karakter elf pemanah rambut perak dan armor teal.',
        ])->assertRedirect();
        $order = Order::first();
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $artist->notifications);

        // artist menerima -> client bayar
        $this->actingAs($artist)->post(route('orders.transition', [$order, 'accept']));
        $order->fresh()->markPaid(); // pembayaran Midtrans disimulasikan di test
        $this->assertSame('in_progress', $order->fresh()->status);

        // artist upload hasil final
        $this->actingAs($artist)->post(route('orders.files.store', $order), [
            'type' => 'final', 'file' => UploadedFile::fake()->create('final.png', 100, 'image/png'),
        ]);
        $this->assertSame('review', $order->fresh()->status);
        $this->assertSame('final', $order->fresh()->load('files')->trackStage());

        // client menyetujui
        $this->actingAs($client)->post(route('orders.transition', [$order, 'complete']));
        $this->assertSame('completed', $order->fresh()->status);
        $this->assertGreaterThanOrEqual(3, $client->notifications()->count());
    }

    public function test_client_cannot_open_artist_pages(): void
    {
        $client = User::factory()->create(['role' => 'client', 'username' => 'cli2']);
        $this->actingAs($client)->get(route('artist.services.index'))->assertForbidden();
    }
}
