<div class="offcanvas offcanvas-end" tabindex="-1" id="attributeOffcanvas" aria-labelledby="attributeOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="attributeOffcanvasLabel">Kelola Atribut</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p class="small text-secondary" id="attributeDescription">Tambah, hapus, atau kelola pilihan untuk field terkait.</p>
        <form id="newAttributeForm" class="mb-3">
            <div class="input-group">
                <input type="text" class="form-control" id="newAttributeValue" placeholder="Tambah nilai baru..." required>
                <button class="btn btn-primary" type="submit">Tambah</button>
            </div>
        </form>
        <ul class="list-group" id="attributeList">
            <!-- Attribute items will be loaded here by JavaScript -->
        </ul>
    </div>
</div>
