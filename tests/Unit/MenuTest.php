<?php

namespace Tests\Unit;

use App\Models\Menu;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuTest extends TestCase
{
    public function test_image_url_uses_public_storage_path_when_image_exists(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('menus/test.jpg', 'dummy-image');

        $menu = new Menu(['image' => 'menus/test.jpg']);

        $this->assertStringContainsString('/storage/menus/test.jpg', $menu->image_url);
    }
}
