<?php

namespace Tests\Feature;

use App\Http\Controllers\ItemController;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Mockery;
use Tests\TestCase;

class ItemImageUpdateTest extends TestCase
{
    public function test_unselected_image_is_preserved_even_if_input_is_null(): void
    {
        $item = $this->updateImage(['image_path' => null]);

        $this->assertSame('items/old.png', $item->image_path);
        Storage::disk('public')->assertExists('items/old.png');
    }

    public function test_checked_image_is_removed(): void
    {
        $item = $this->updateImage(['remove_image' => '1']);

        $this->assertNull($item->image_path);
        Storage::disk('public')->assertMissing('items/old.png');
        $this->assertArrayNotHasKey('remove_image', $item->getAttributes());
    }

    public function test_new_image_replaces_old_image_even_when_removal_is_checked(): void
    {
        $image = UploadedFile::fake()->image('new.png');
        $item = $this->updateImage(['remove_image' => '1'], $image);

        $this->assertSame('items/'.$image->hashName(), $item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
        Storage::disk('public')->assertMissing('items/old.png');
    }

    public function test_false_removal_flag_keeps_existing_image(): void
    {
        $item = $this->updateImage(['remove_image' => '0']);

        $this->assertSame('items/old.png', $item->image_path);
        Storage::disk('public')->assertExists('items/old.png');
    }

    private function updateImage(array $input, ?UploadedFile $image = null): Item
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/old.png', 'original image');

        $request = UpdateItemRequest::create(
            '/items/1/update',
            'PUT',
            ['name' => '更新した商品'] + $input,
            [],
            $image ? ['image_path' => $image] : []
        );
        $rules = (new UpdateItemRequest)->rules();
        $request->setValidator(Validator::make($request->all(), [
            'name' => $rules['name'],
            'image_path' => $rules['image_path'],
            'remove_image' => $rules['remove_image'],
        ]));

        // DBへの保存だけを代替し、画像処理は実際のコントローラーを実行する
        $item = Mockery::mock(Item::class)->makePartial();
        $item->forceFill(['id' => 1, 'image_path' => 'items/old.png']);
        $item->shouldReceive('update')->once()->andReturnUsing(function (array $data) use ($item) {
            $item->forceFill($data);

            return true;
        });

        $response = (new ItemController)->update($request, $item);
        $this->assertSame(route('items.show', 1), $response->getTargetUrl());
        $this->assertSame('更新した商品', $item->name);

        return $item;
    }
}
