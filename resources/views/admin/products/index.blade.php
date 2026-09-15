@extends('layouts.admin')
@section('title', 'จัดการสินค้า')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">จัดการสินค้า</div>
        <div class="page-subtitle">สินค้าทั้งหมด {{ $products->total() }} รายการ</div>
    </div>
    @can('product_manage')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> เพิ่มสินค้าใหม่</a>
    @endcan
</div>

<form method="GET" class="filter-bar">
    <div class="filter-item" style="flex:2;">
        <label>ค้นหา</label>
        <input type="text" name="search" class="form-control" placeholder="ชื่อสินค้า, SKU..." value="{{ request('search') }}">
    </div>
    <div class="filter-item">
        <label>หมวดหมู่</label>
        <select name="category_id" class="form-control">
            <option value="">ทั้งหมด</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="filter-item">
        <label>ประเภทสินค้า</label>
        <select name="product_type_id" class="form-control">
            <option value="">ทั้งหมด</option>
            @foreach($productTypes as $pt)
            <option value="{{ $pt->id }}" {{ request('product_type_id') == $pt->id ? 'selected' : '' }}>{{ $pt->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="filter-item">
        <label>สถานะ</label>
        <select name="status" class="form-control">
            <option value="">ทั้งหมด</option>
            <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>เปิดใช้งาน</option>
            <option value="inactive" {{ request('status')=='inactive' ? 'selected' : '' }}>ปิดใช้งาน</option>
            <option value="low_stock" {{ request('status')=='low_stock' ? 'selected' : '' }}>สต๊อกใกล้หมด</option>
        </select>
    </div>
    <div class="filter-item">
        <label>ป้ายกำกับ</label>
        <select name="flag" class="form-control">
            <option value="">ทั้งหมด</option>
            <option value="featured"   {{ request('flag')==='featured'   ? 'selected' : '' }}>⭐ สินค้าแนะนำ</option>
            <option value="new"        {{ request('flag')==='new'        ? 'selected' : '' }}>✨ สินค้าใหม่</option>
            <option value="bestseller" {{ request('flag')==='bestseller' ? 'selected' : '' }}>🔥 สินค้าขายดี</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> ค้นหา</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
</form>

<div class="table-wrap">
    <table>
        <thead><tr>
            <th width="40">#</th>
            <th width="60">รูป</th><th>ชื่อสินค้า</th><th>หมวดหมู่</th><th>ประเภท</th><th>ราคา</th>
            <th>สต๊อก</th><th>สถานะ</th><th width="130">จัดการ</th>
        </tr></thead>
        <tbody>
        @forelse($products as $no=>$product)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>
                @if($product->images->first())
                    <img src="{{ media_url($product->images->first()->image_path) }}" style="width:50px;height:50px;object-fit:cover;border-radius:10px;">
                @else
                    <div style="width:50px;height:50px;background:#f0f4f0;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#ccc;"><i class="bi bi-image"></i></div>
                @endif
            </td>
            <td>
                <div style="font-weight:700;">{{ $product->name }}</div>
                <div style="font-size:12px;color:#888;">SKU: {{ $product->sku ?? '-' }}</div>
                <div style="display:flex;gap:4px;margin-top:4px;">
                    @if($product->is_new)<span class="status-badge status-green" style="font-size:10px;">ใหม่</span>@endif
                    @if($product->is_featured)<span class="status-badge status-blue" style="font-size:10px;">แนะนำ</span>@endif
                    @if($product->is_bestseller)<span class="status-badge" style="background:#fef9c3;color:#854d0e;font-size:10px;">ขายดี</span>@endif
                </div>
            </td>
            <td style="font-size:13px;">{{ $product->category?->name ?? '-' }}</td>
            <td>
                @if($product->productType)
                    <span class="status-badge status-blue" style="font-size:11px;">{{ $product->productType->name }}</span>
                @else
                    <span style="color:#ccc;font-size:13px;">-</span>
                @endif
            </td>
            <td>
                <div style="font-weight:700;color:var(--g600);">฿{{ number_format($product->current_price, 0) }}</div>
                @if($product->sale_price)
                    <div style="font-size:12px;color:#aaa;text-decoration:line-through;">฿{{ number_format($product->price, 0) }}</div>
                @endif
            </td>
            <td>
                @php
                    $anyVariantLow = $product->variants->contains(fn($v) => $v->isLowStock());
                @endphp
                @if($product->isLowStock() || $anyVariantLow)
                    <span style="color:#e74c3c;font-weight:700;">{{ $product->stock_quantity }} <i class="bi bi-exclamation-triangle-fill"></i></span>
                @else
                    <span style="font-weight:600;">{{ $product->stock_quantity }}</span>
                @endif
                @php
                    // สรุปสต๊อกรายสี: ชื่อสี => [สต๊อกรวม, ต่ำหรือไม่]
                    $colorStock = [];
                    foreach ($product->variants as $v) {
                        if (!$v->color) continue;
                        $name = $v->color->name;
                        $colorStock[$name] ??= ['qty' => 0, 'low' => false];
                        $colorStock[$name]['qty'] += (int) $v->stock_quantity;
                        if ($v->isLowStock()) $colorStock[$name]['low'] = true;
                    }
                @endphp
                @if(!empty($colorStock))
                <div style="display:flex;flex-direction:column;gap:2px;margin-top:4px;">
                    @foreach($colorStock as $cname => $info)
                    <span style="font-size:11px;{{ $info['low'] ? 'color:#e74c3c;font-weight:700;' : 'color:#888;' }}">
                        {{ $cname }}: {{ $info['qty'] }}{{ $info['low'] ? ' ⚠' : '' }}
                    </span>
                    @endforeach
                </div>
                @endif
            </td>
            <td>
                <span class="status-badge {{ $product->is_active ? 'status-green' : 'status-red' }}">
                    {{ $product->is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
                </span>
            </td>
            <td>
                <div style="display:flex;gap:6px;">
                    <a href="{{ route('shop.show', $product->slug) }}" class="btn btn-sm btn-light" target="_blank" title="ดูหน้าเว็บ"><i class="bi bi-eye"></i></a>
                    @can('product_manage')
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-light" title="แก้ไข"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('ลบสินค้านี้?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="ลบ"><i class="bi bi-trash"></i></button>
                    </form>
                    @endcan
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" style="text-align:center;padding:40px;color:#aaa;"><i class="bi bi-box-seam" style="font-size:32px;display:block;margin-bottom:8px;"></i>ไม่พบสินค้า</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="padding:16px 20px;display:flex;justify-content:center;">{{ $products->links() }}</div>
</div>
@endsection
