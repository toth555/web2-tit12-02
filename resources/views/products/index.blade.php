
@extends('layout.app')

@section('title', 'รายการสินค้า')

@section('content')

<style>
    .cute-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 30px;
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

    .cute-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border-radius: 15px;
        text-align: center;
    }

    .cute-table th {
        background: linear-gradient(135deg, #f7a9c4, #d9b8f5);
        color: white;
        padding: 16px 12px;
        font-weight: bold;
    }

    .cute-table td {
        padding: 15px 12px;
        color: #8e6880;
        border-bottom: 1px solid #ffe4ed;
        background: #fffafd;
    }

    .cute-table tr:hover td {
        background: #fff0f6;
    }

    .cute-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 15px;
        border: 3px solid #ffe0ed;
        box-shadow: 0 3px 8px rgba(220, 150, 180, 0.15);
    }

    .btn-edit {
        display: inline-block;
        padding: 8px 16px;
        background: #e6d9ff;
        color: #7952b3;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-delete {
        display: inline-block;
        padding: 8px 16px;
        background: #ffdce5;
        color: #d65a7a;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-edit:hover,
    .btn-delete:hover {
        transform: translateY(-3px);
        opacity: 0.8;
    }

    .cute-id {
        background: #f5eaff;
        color: #9569bd;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: bold;
    }

    .cute-price {
        color: #e47ca5;
        font-weight: bold;
    }
</style>

<div class="cute-container">

    <div style="text-align:center; font-size:40px;">
        🛍️
    </div>

    <h2 class="cute-title">รายการสินค้าทั้งหมด</h2>

    <p class="cute-subtitle">
        ♡ ยินดีต้อนรับสู่ร้านค้าน่ารัก ๆ ของเรา ♡
    </p>

    <div style="overflow-x:auto;">
        <table class="cute-table">

            <tr>
                <th>รหัส</th>
                <th>ชื่อสินค้า</th>
                <th>ราคา</th>
                <th>รายละเอียด</th>
                <th>ภาพสินค้า</th>
                <th>จัดการ</th>
            </tr>

            @foreach ($products as $p)
            <tr>
                <td>
                    <span class="cute-id">
                        {{ $p->id }}
                    </span>
                </td>

                <td>{{ $p->name }}</td>

                <td>
                    <span class="cute-price">
                        {{ $p->price }} ฿
                    </span>
                </td>

                <td>{{ $p->desc }}</td>

                <td>
                    <img src="{{ $p->image }}"
                         alt="ภาพสินค้า"
                         class="cute-image">
                </td>

                <td>
                    <a href="{{ route('products.edit', $p) }}"
                       class="btn-edit">
                        ✏️ แก้ไข
                    </a>

                    <a href="{{ route('products.delete', $p) }}"
                       class="btn-delete"
                       onclick="return confirm('💗 ต้องการลบสินค้านี้ใช่ไหม?')">
                        🗑️ ลบ
                    </a>
                </td>
            </tr>
            @endforeach

        </table>
    </div>

    <p style="text-align:center; color:#d99ab5; margin-top:25px;">
        🌸 Thank you for visiting our cute shop 🌸
    </p>

</div>

@endsection
