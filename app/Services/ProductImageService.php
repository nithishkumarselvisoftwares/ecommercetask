<?php
namespace App\Services;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class ProductImageService {
    public function store(Product $product, array $files): void { foreach($files as $file){ $product->images()->create(['image'=>$this->storeFile($file)]); } }
    public function remove(Product $product, array $ids): void { $product->images()->whereIn('id',$ids)->get()->each(function(ProductImage $image): void { Storage::disk('public')->delete($image->image); $image->delete(); }); }
    public function deleteAll(Product $product): void { $product->images()->get()->each(fn(ProductImage $image)=>Storage::disk('public')->delete($image->image)); $product->images()->delete(); }
    private function storeFile(UploadedFile $file): string { return $file->storeAs('products',Str::uuid().'.'.$file->extension(),'public'); }
}
