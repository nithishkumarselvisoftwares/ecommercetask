<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
class CategoryController extends Controller {
 public function index(Request $request):View{$query=Category::withCount('products');if($request->filled('search'))$query->where('name','like','%'.$request->string('search')->trim().'%');return view('admin.categories.index',['categories'=>$query->latest()->paginate(15)->withQueryString()]);}
 public function create():View{return view('admin.categories.form',['category'=>new Category]);}
 public function store(StoreCategoryRequest $request):RedirectResponse{$data=$request->safe()->except('image');$data['slug']=$data['slug']?:Str::slug($data['name']).'-'.Str::lower(Str::random(5));$data['image']=$request->file('image')->store('categories','public');$data['image_url']=$data['image'];Category::create($data);return redirect()->route('admin.categories.index')->with('success','Category created successfully.');}
 public function edit(Category $category):View{return view('admin.categories.form',['category'=>$category]);}
 public function update(UpdateCategoryRequest $request,Category $category):RedirectResponse{$data=$request->safe()->except('image');$data['slug']=$data['slug']?:$category->slug;if($request->hasFile('image')){Storage::disk('public')->delete($category->image);$data['image']=$request->file('image')->store('categories','public');$data['image_url']=$data['image'];}$category->update($data);return redirect()->route('admin.categories.index')->with('success','Category updated successfully.');}
 public function destroy(Category $category):RedirectResponse{if($category->products()->exists())return redirect()->route('admin.categories.index')->withErrors(['category'=>'Cannot delete a category containing products.']);Storage::disk('public')->delete($category->image);$category->delete();return redirect()->route('admin.categories.index')->with('success','Category deleted successfully.');}
}
