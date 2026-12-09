@extends('layouts.admin')
@section('title', $product->exists ? 'Edit product' : 'New product')
@section('content')
<h1 class="h3 mb-3">{{ $product->exists ? 'Edit' : 'New' }} product</h1>
@php
  $rows = old('variants', $product->exists ? $product->variants->map(fn ($v) => ['id' => $v->id, 'size' => $v->size, 'color' => $v->color, 'stock' => $v->stock])->all() : [['size' => 'M', 'color' => 'Blush', 'stock' => 5]]);
@endphp
<form method="POST" enctype="multipart/form-data" class="filters" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">@csrf @if($product->exists) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-md-6"><label>Name</label><input class="form-control" name="name" value="{{ old('name', $product->name) }}" required></div>
    <div class="col-md-3"><label>Category</label><select class="form-select" name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><label>Brand</label><select class="form-select" name="brand_id"><option value="">—</option>@foreach($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>@endforeach</select></div>
    <div class="col-12"><label>Description</label><textarea class="form-control" name="description" rows="3" required>{{ old('description', $product->description) }}</textarea></div>
    <div class="col-md-3"><label>Price</label><input class="form-control" type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required></div>
    <div class="col-md-3"><label>Sale price</label><input class="form-control" type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"></div>
    <div class="col-md-3 pt-4"><label class="d-flex gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Featured</label></div>
    <div class="col-md-3 pt-4"><label class="d-flex gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Active</label></div>
  </div>
  <label class="mt-3">Variants (size / color / stock)</label>
  <div id="vrows">@foreach($rows as $i => $r)
    <div class="vrow"><input type="hidden" name="variants[{{ $i }}][id]" value="{{ $r['id'] ?? '' }}">
      <input class="form-control" name="variants[{{ $i }}][size]" value="{{ $r['size'] }}" placeholder="Size" required>
      <input class="form-control" name="variants[{{ $i }}][color]" value="{{ $r['color'] }}" placeholder="Color" required>
      <input class="form-control" type="number" min="0" name="variants[{{ $i }}][stock]" value="{{ $r['stock'] }}" required>
      <button type="button" class="mbtn ghost sm" onclick="this.parentNode.remove()">✕</button></div>@endforeach</div>
  <button type="button" class="mbtn ghost sm mt-2" id="addv">+ Add variant</button>

  <label class="mt-3">Images</label>
  @if($product->exists)<div class="thumbs mb-2">@foreach($product->images as $img)<label class="text-center"><img src="{{ asset('storage/'.$img->path) }}" alt=""><br><input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> remove</label>@endforeach</div>@endif
  <input class="form-control" type="file" name="images[]" accept="image/*" multiple>
  @error('images.*')<small class="err">{{ $message }}</small>@enderror
  <button class="mbtn mt-4">Save product</button>
</form>
<script>
var n = {{ count($rows) }};
document.getElementById('addv').onclick = function () {
  var d = document.createElement('div'); d.className = 'vrow';
  d.innerHTML = '<input type="hidden" name="variants['+n+'][id]"><input class="form-control" name="variants['+n+'][size]" placeholder="Size" required><input class="form-control" name="variants['+n+'][color]" placeholder="Color" required><input class="form-control" type="number" min="0" name="variants['+n+'][stock]" value="0" required><button type="button" class="mbtn ghost sm" onclick="this.parentNode.remove()">✕</button>';
  document.getElementById('vrows').appendChild(d); n++;
};
</script>
@endsection
