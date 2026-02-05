@extends('layouts.admin')

@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('admin.pages.menuManager.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Menu Halaman Publik</h5>
            <button type="button" id="add-menu-item" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Menu</button>
        </div>
        <div class="card-body">
            <p class="text-secondary small">Seret dan lepas item untuk mengubah urutan. Gunakan nama ikon dari <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>.</p>
            <ul class="list-group" id="menu-list">
                @foreach($menus as $index => $menu)
                <li class="list-group-item">
                    <div class="row align-items-center">
                        <div class="col-auto text-secondary" style="cursor: move;">
                            <i class="bi bi-grip-vertical"></i>
                        </div>
                        <input type="hidden" name="menus[{{ $index }}][id]" value="{{ $menu['id'] }}">
                        <div class="col-md-3">
                             <div class="input-group">
                                <span class="input-group-text"><i class="bi {{ $menu['icon'] }}"></i></span>
                                <input type="text" class="form-control" name="menus[{{ $index }}][name]" value="{{ $menu['name'] }}" placeholder="Nama Menu">
                             </div>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" name="menus[{{ $index }}][path]" value="{{ $menu['path'] }}" placeholder="Path/URL">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control icon-input" name="menus[{{ $index }}][icon]" value="{{ $menu['icon'] }}" placeholder="Nama Ikon">
                        </div>
                        <div class="col-md-2 d-flex justify-content-between align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="menus[{{ $index }}][visible]" value="true" @checked($menu['visible'])>
                                <label class="form-check-label">Tampil</label>
                            </div>
                            <button type="button" class="btn-icon text-danger btn-delete-item"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </div>
</form>

<!-- Template for new menu item -->
<template id="menu-item-template">
    <li class="list-group-item">
        <div class="row align-items-center">
            <div class="col-auto text-secondary" style="cursor: move;">
                <i class="bi bi-grip-vertical"></i>
            </div>
            <input type="hidden" name="menus[__INDEX__][id]" value="">
            <div class="col-md-3">
                 <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                    <input type="text" class="form-control" name="menus[__INDEX__][name]" value="" placeholder="Nama Menu Baru">
                 </div>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="menus[__INDEX__][path]" value="/" placeholder="Path/URL">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control icon-input" name="menus[__INDEX__][icon]" value="bi-link-45deg" placeholder="Nama Ikon">
            </div>
            <div class="col-md-2 d-flex justify-content-between align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="menus[__INDEX__][visible]" value="true" checked>
                    <label class="form-check-label">Tampil</label>
                </div>
                <button type="button" class="btn-icon text-danger btn-delete-item"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
    </li>
</template>

@endsection

@push('scripts')
<!-- SortableJS library -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuList = document.getElementById('menu-list');
    const addMenuButton = document.getElementById('add-menu-item');
    const template = document.getElementById('menu-item-template');
    
    // Make list sortable
    new Sortable(menuList, {
        animation: 150,
        handle: '.bi-grip-vertical',
        onUpdate: function () {
            updateInputNames();
        }
    });

    function updateInputNames() {
        menuList.querySelectorAll('li').forEach((li, index) => {
            li.querySelectorAll('input, select').forEach(input => {
                input.name = input.name.replace(/menus\[\d+\]/, `menus[${index}]`);
            });
        });
    }

    function addEventListeners(listItem) {
        // Delete button
        listItem.querySelector('.btn-delete-item').addEventListener('click', function() {
            if (confirm('Anda yakin ingin menghapus item menu ini?')) {
                listItem.remove();
                updateInputNames();
            }
        });

        // Icon preview
        listItem.querySelector('.icon-input').addEventListener('input', function() {
            const iconPreview = this.closest('.input-group').querySelector('.input-group-text i');
            iconPreview.className = 'bi ' + this.value;
        });
    }

    // Add listeners to existing items
    menuList.querySelectorAll('li').forEach(addEventListeners);

    // Add new menu item
    addMenuButton.addEventListener('click', function() {
        const newIndex = menuList.children.length;
        const clone = template.content.cloneNode(true);
        
        // Update names for the new item
        clone.querySelector('li').innerHTML = clone.querySelector('li').innerHTML.replace(/__INDEX__/g, newIndex);
        
        const newItem = clone.firstElementChild;
        // Generate a unique ID for the new item
        newItem.querySelector('input[name^="menus"][name$="[id]"]').value = 'new-' + Date.now();
        
        menuList.appendChild(newItem);
        addEventListeners(menuList.lastElementChild);
    });
});
</script>
@endpush
