<?php

namespace Tests\Feature;

use App\Http\Controllers\ItemController;
use App\Models\Item;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ItemImageDeleteTest extends TestCase
{
    public function test_image_is_deleted_after_product_deletion(): void
    {
        $item = $this->imageItem(false);
        $item->shouldReceive('delete')->once()->andReturnUsing(function () {
            Storage::disk('public')->assertExists('items/delete-test.png');

            return true;
        });

        $response = (new ItemController)->destroy($item);

        Storage::disk('public')->assertMissing('items/delete-test.png');
        $this->assertSame(route('items.index'), $response->getTargetUrl());
        $this->assertTrue(session()->has('success'));
    }

    public function test_history_prevents_product_and_image_deletion(): void
    {
        $item = $this->imageItem(true);
        $item->shouldNotReceive('delete');

        (new ItemController)->destroy($item);

        Storage::disk('public')->assertExists('items/delete-test.png');
        $this->assertTrue(session()->has('error'));
    }

    public function test_image_remains_if_product_deletion_fails(): void
    {
        $item = $this->imageItem(false);
        $item->shouldReceive('delete')->once()->andThrow(new RuntimeException('DB failure'));

        $this->expectException(RuntimeException::class);
        try {
            (new ItemController)->destroy($item);
        } finally {
            Storage::disk('public')->assertExists('items/delete-test.png');
        }
    }

    private function imageItem(bool $hasHistory): Item
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/delete-test.png', 'test image');

        $history = Mockery::mock(HasMany::class);
        $history->shouldReceive('exists')->once()->andReturn($hasHistory);
        $item = Mockery::mock(Item::class)->makePartial();
        $item->forceFill(['id' => 1, 'image_path' => 'items/delete-test.png']);
        $item->shouldReceive('stockMovements')->once()->andReturn($history);

        return $item;
    }
}
