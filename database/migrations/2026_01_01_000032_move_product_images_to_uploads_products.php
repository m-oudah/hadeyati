<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $oldProductsDir = public_path('images/products');
        $newProductsDir = public_path('uploads/products');

        File::ensureDirectoryExists($newProductsDir);

        // Move all product image files from public/images/products -> public/uploads/products
        if (File::isDirectory($oldProductsDir)) {
            foreach (File::files($oldProductsDir) as $file) {
                $target = $newProductsDir . DIRECTORY_SEPARATOR . $file->getFilename();
                File::move($file->getPathname(), $target);
            }

            if (empty(File::allFiles($oldProductsDir)) && empty(File::directories($oldProductsDir))) {
                File::deleteDirectory($oldProductsDir);
            }
        }

        // Update items.image_path in DB from images/products/... -> uploads/products/...
        if (Schema::hasTable('items') && Schema::hasColumn('items', 'image_path')) {
            DB::table('items')
                ->where('image_path', 'like', 'images/products/%')
                ->update([
                    'image_path' => DB::raw("REPLACE(image_path, 'images/products/', 'uploads/products/')"),
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive rollback
    }
};
