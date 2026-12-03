<div class="block block-rounded" style="overflow-x: hidden;" @yield('root-attributes')>
    <div class="block-content block-content-full">
        @yield('alerts')

        <div class="row">
            <div class="col-sm-12 d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div class="input-group datatable-search">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fa fa-search"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control" id="datatable-search" name="datatable-search"
                        placeholder="Rechercher" wire:model.live.debounce="search">
                </div>

                @yield('new-entry')
            </div>
        </div>

        <div class="datatable-container mt-2 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                @foreach ($this->columns as $col => $colAttrs)
                                    <th>
                                        @if (!array_key_exists('sortable', $colAttrs) || !$colAttrs['sortable'])
                                            {{ $colAttrs['name'] }}
                                        @else
                                            <a wire:click="sort('{{ $col }}')" style="cursor: pointer;">
                                                <span>{{ $colAttrs['name'] }}</span>
                                                <i @class([
                                                    'fa',
                                                    'fa-sort' => $this->sortBy !== $col,
                                                    'fa-sort-up' => $this->sortBy === $col && $this->sortOrder === 'asc',
                                                    'fa-sort-down' => $this->sortBy === $col && $this->sortOrder === 'desc',
                                                ])></i>
                                            </a>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @yield('tbody-content')
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-1 row">
                <div class="col-sm-12">
                    {{ $this->items->links('vendor.pagination.bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    @yield('modals')
</div>
