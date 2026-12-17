
@extends('layout.app')

@section('title', 'แก้ไขสินค้า')

@section('content')

<style>
    .cute-container {
        max-width: 650px;
        margin: 40px auto;
        padding: 35px;
        background: #fff;
        border-radius: 25px;
        box-shadow: 0 8px 25px rgba(220, 150, 180, 0.15);
        border: 2px solid #ffe4ed;
    }

    .cute-title {
        text-align: center;
        color: #d66b91;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .cute-subtitle {
        text-align: center;
        color: #b49aaa;
        margin-bottom: 30px;
    }

    .cute-icon {
        text-align: center;
        font-size: 40px;
        margin-bottom: 10px;
    }

    .cute-label {
        display: block;
        color: #a65f83;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .cute-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #f9dce8;
        border-radius: 15px;
        outline: none;
        background: #fffafd;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .cute-input:focus {
        border-color: #e99cbd;
        box-shadow: 0 0 8px rgba(233, 156, 189, 0.2);
    }

    .cute-button {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 15px;
        background: linear-gradient(135deg, #f7a9c4, #d9b8f5);
        color: white;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .cute-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(220, 150, 180, 0.3);
    }
</style>

<div class="cute-container">

    <div class="cute-icon">🧸</div>

    <h2 class="cute-title">แก้ไขสินค้า</h2>

    <p class="cute-subtitle">
        ♡ มาอัปเดตข้อมูลสินค้าให้น่ารักกัน ♡
    </p>

    <form action="{{ route('products.update', $products) }}" method="post">
        @csrf
        @method('PUT')

        <label class="cute-label">🌷 ชื่อสินค้า</label>
        <input type="text" name="name"
               class="cute-input"
               value="{{ $products->name }}"
               placeholder="กรอกชื่อสินค้า...">

        <label class="cute-label">💰 ราคา</label>
        <input type="text" name="price"
               class="cute-input"
               value="{{ $products->price }}"
               placeholder="กรอกราคาสินค้า...">

        <label class="cute-label">📝 รายละเอียด</label>
        <input type="text" name="desc"
               class="cute-input"
               value="{{ $products->desc }}"
               placeholder="รายละเอียดสินค้า...">

        <label class="cute-label">🖼️ ลิงค์ภาพ</label>
        <input type="text" name="image"
               class="cute-input"
               value="{{ $products->image }}"
               placeholder="วางลิงค์รูปภาพที่นี่...">

        <button type="submit" class="cute-button">
            💗 บันทึกการแก้ไข 💗
        </button>

    </form>

</div>

@endsection

