<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2">
            <select wire:model="perPage" class="form-control form-control-sm" style="width: 100%">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <div class="col-lg-7"></div>
        <div class="col-lg-3">
            <div class="input-group">
                <input type="text" class="form-control form-control-sm" placeholder="Search.." wire:model="search">
            </div>
        </div>
    </div>
</div>
