<form method="get" class="row g-2 mb-4">
    <div class="col"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder ?? 'Cari...' }}"></div>
    <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>
