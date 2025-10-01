@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #6f42c1;
        --primary-dark: #5b2fb6;
        --secondary-color: #6f42c1;
        --accent-color: #f3eaff;
        --success-color: #49c76a;
        --warning-color: #ffc107;
        --danger-color: #e35d6a;
        --light-bg: #ffffff;
        --dark-bg: #212529;
        --text-dark: #212529;
        --text-light: #6c757d;
        --border-color: #dee2e6;
        --shadow: 0 10px 25px rgba(111,66,193,0.15);
        --shadow-lg: 0 20px 40px rgba(111,66,193,0.18);
    }
    
    body {
        background: linear-gradient(135deg, #6f42c1 0%, #5b2fb6 100%);
        min-height: 100vh;
    }
    
    .modern-card {
        background: #ffffff;
        backdrop-filter: blur(6px);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        box-shadow: var(--shadow);
        color: var(--text-dark);
        transition: all 0.3s ease;
    }
    
    .modern-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
    
    .modern-header { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); border-radius: 14px 14px 0 0; padding: 20px 24px; border: none; color: #fff; }
    
    .modern-form-control { background:#fff; border:2px solid var(--border-color); color:var(--text-dark); border-radius: 10px; padding: 10px 14px; transition: all .2s ease; backdrop-filter: blur(5px); }
    .modern-form-control:focus { background:#fff; border-color: var(--primary-color); color: var(--text-dark); box-shadow: 0 0 0 .2rem rgba(111,66,193,.15); }
    .modern-form-control::placeholder { color: var(--text-light); }
    
    .modern-btn { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); border:none; color:#fff; border-radius:10px; padding:10px 18px; transition: all .2s ease; font-weight:600; box-shadow: var(--shadow); }
    .modern-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-lg); color:#fff; }
    .modern-btn-success { background: linear-gradient(135deg, #49c76a, #2f9e44); }
    .modern-btn-success:hover { background: linear-gradient(135deg, #43b964, #2b8a3e); }
    .modern-btn-danger { background: linear-gradient(135deg, #e35d6a, #d64554); }
    .modern-btn-danger:hover { background: linear-gradient(135deg, #d9525f, #c53f4d); }
    
    .modern-breadcrumb { background:#fff; border-radius:12px; padding:12px 18px; margin-bottom:20px; border:1px solid var(--border-color); }
    .modern-breadcrumb .breadcrumb {
        margin: 0;
        background: none;
    }
    
    .modern-breadcrumb .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }
    
    .modern-breadcrumb .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }
    
    .modern-breadcrumb .breadcrumb-item.active {
        color: var(--text-light);
    }
    
    .modern-title { color: var(--text-dark); text-shadow:none; font-size: 2rem; }
    
    .modern-alert { background: #ffffff; border: 2px solid var(--border-color); color: var(--text-dark); border-radius: 12px; padding: 16px; margin-bottom: 16px; backdrop-filter: blur(6px); }
    .modern-alert-success { border-color: #2b8a3e; background: #e6ffec; }
    .modern-alert-danger { border-color: #c92a2a; background: #fff5f5; }
    
    .modern-item { background:#fff; border: 2px solid var(--border-color); border-radius: 12px; padding: 16px; margin-bottom: 12px; transition: border-color .2s ease, transform .2s ease; }
    .modern-item:hover { border-color: var(--primary-color); transform: translateY(-2px); box-shadow: var(--shadow); }
    
    .modern-label { color: var(--text-dark); font-weight: 600; margin-bottom: 8px; }
    
    .modern-section { background:#fff; border: 2px solid var(--border-color); border-radius: 14px; padding: 24px; margin-bottom: 16px; }
    .modern-section-title { color: var(--text-dark); font-weight:700; font-size:1.2rem; margin-bottom:16px; text-transform:uppercase; letter-spacing:1px; border-bottom:3px solid var(--primary-color); padding-bottom:8px; }
    .modern-select { background:#fff; border:2px solid var(--border-color); color:var(--text-dark); border-radius:10px; padding:8px 12px; font-size:12px; }
    .modern-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 .2rem rgba(111,66,193,.15); }
</style>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="modern-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            @php
                $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
                $prefix = $isAdmin ? 'admin' : 'kasir';
            @endphp
            <li class="breadcrumb-item"><a href="{{ route($prefix.'.transaksi.index') }}">Daftar Transaksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Transaksi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="modern-title">Tambah Transaksi</h1>
        @php
            $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
            $prefix = $isAdmin ? 'admin' : 'kasir';
        @endphp
        <div class="d-flex gap-3">
            <a href="{{ route($prefix.'.transaksi.index') }}" class="btn modern-btn">
                <i class="bi bi-list-ul me-2"></i>Daftar Transaksi
            </a>
            <a href="{{ route('dashboard') }}" class="btn modern-btn">
                <i class="bi bi-house me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="card modern-card">
        <div class="modern-header">
            <h5 class="mb-0 text-white"><i class="bi bi-plus-circle me-2"></i>Entri Transaksi Baru</h5>
        </div>
        <div class="card-body">
            @php
                $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
                $routeName = $isAdmin ? 'admin.transaksi.store' : 'kasir.transaksi.store';
            @endphp
            
            @if (session('success'))
                <div class="modern-alert modern-alert-success alert-dismissible fade show">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-3"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="modern-alert modern-alert-danger">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle me-3 mt-1"></i>
                        <div>
                            <h6 class="mb-2">Terjadi kesalahan:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            
            <form method="POST" action="{{ route($routeName) }}">
                @csrf
                
                <!-- Informasi Dasar -->
                <div class="modern-section">
                    <h6 class="modern-section-title"><i class="bi bi-info-circle me-2"></i>Informasi Dasar</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="modern-label">Pelanggan</label>
                            <select name="id_member" class="form-select modern-select" required>
                                <option value="">- Pilih Pelanggan -</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="modern-label">Batas Waktu</label>
                            <input type="datetime-local" name="batas_waktu" class="form-control modern-form-control" 
                                   value="{{ now()->addDays(3)->format('Y-m-d\TH:i') }}" required/>
                        </div>
                        <div class="col-md-4">
                            <label class="modern-label">Biaya Tambahan</label>
                            <input type="number" step="0.01" name="biaya_tambahan" class="form-control modern-form-control" value="0" placeholder="0"/>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="modern-label">Diskon (%)</label>
                            <input type="number" step="0.01" name="diskon" class="form-control modern-form-control" value="0" placeholder="0"/>
                        </div>
                        <div class="col-md-6">
                            <label class="modern-label">Pajak (%)</label>
                            <input type="number" name="pajak" class="form-control modern-form-control" value="0" placeholder="0"/>
                        </div>
                    </div>
                </div>

                <!-- Item Transaksi -->
                <div class="modern-section">
                    <h6 class="modern-section-title"><i class="bi bi-list-ul me-2"></i>Item Transaksi</h6>
                    <div id="items">
                        <div class="modern-item">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label class="modern-label">Paket</label>
                                    <select name="items[0][id_paket]" class="form-select modern-select" required>
                                        <option value="">- Pilih Paket -</option>
                                        @foreach($pakets as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama_paket }} ({{ $p->jenis }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="modern-label">Qty</label>
                                    <input name="items[0][quantity]" type="number" step="0.1" min="0.1" class="form-control modern-form-control" required placeholder="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="modern-label">Keterangan</label>
                                    <input name="items[0][keterangan]" type="text" class="form-control modern-form-control" placeholder="Opsional">
                                </div>
                                <div class="col-md-1">
                                    <label class="modern-label">&nbsp;</label>
                                    <button type="button" class="btn modern-btn modern-btn-danger w-100" onclick="this.closest('.modern-item').remove()" style="display: none;" id="removeFirst">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-3 mt-4">
                    <button type="button" class="btn modern-btn modern-btn-success" id="addItem">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Item
                    </button>
                    <button type="submit" class="btn modern-btn">
                        <i class="bi bi-check-circle me-2"></i>Simpan Transaksi
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn modern-btn">
                        <i class="bi bi-house me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const addBtn = document.getElementById('addItem');
    const items = document.getElementById('items');
    let index = 1;
    
    addBtn.addEventListener('click', () => {
        const firstRemoveBtn = document.getElementById('removeFirst');
        if (firstRemoveBtn) { firstRemoveBtn.style.display = 'block'; }
        
        const tpl = items.querySelector('.modern-item').cloneNode(true);
        tpl.querySelectorAll('select, input').forEach(el => {
            if (el.name.includes('id_paket')) el.name = `items[${index}][id_paket]`;
            if (el.name.includes('quantity')) { el.name = `items[${index}][quantity]`; el.value = ''; }
            if (el.name.includes('keterangan')) { el.name = `items[${index}][keterangan]`; el.value = ''; }
        });
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn modern-btn modern-btn-danger w-100';
        removeBtn.innerHTML = '<i class="bi bi-trash"></i>';
        removeBtn.onclick = () => tpl.remove();
        
        const col = tpl.querySelector('.col-md-1');
        col.innerHTML = '';
        col.appendChild(removeBtn);
        
        items.appendChild(tpl);
        index++;
    });
    
    const form = document.querySelector('form');
    form.addEventListener('submit', (e) => {
        const memberSelect = document.querySelector('select[name="id_member"]');
        const itemBlocks = document.querySelectorAll('.modern-item');
        
        if (!memberSelect.value) {
            e.preventDefault();
            showInlineAlert('Pilih pelanggan terlebih dahulu');
            return;
        }
        
        let hasValidItem = false;
        itemBlocks.forEach(block => {
            const paket = block.querySelector('select[name*="id_paket"]');
            const qty = block.querySelector('input[name*="quantity"]');
            if (paket && qty && paket.value && qty.value && parseFloat(qty.value) > 0) {
                hasValidItem = true;
            }
        });
        
        if (!hasValidItem) {
            e.preventDefault();
            showInlineAlert('Minimal harus ada 1 item dengan paket dan jumlah yang valid');
            return;
        }
    });
    
    function showInlineAlert(message){
        const alertHtml = `
            <div class="modern-alert modern-alert-danger position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle me-3"></i>
                    <span>${message}</span>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        setTimeout(() => { const a = document.querySelector('.modern-alert'); if (a) a.remove(); }, 3000);
    }
});
</script>
@endsection

