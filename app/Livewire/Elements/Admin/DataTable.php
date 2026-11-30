<?php
namespace App\Livewire\Elements\Admin;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Number;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
{
    use WithPagination;

    /**
     * The actual Model to query from
     */
    public string $model;

    /**
     * List of the datatable columns. Note that sortable
     * is considered false if not specified.
     * @var array<string, array<string, string|bool>>
     */
    public array $columns = [
        'created_at' => ['name' => 'Ajouté le', 'sortable' => true],
        'updated_at' => ['name' => 'Mis à jour le', 'sortable' => true],
    ];

    /**
     * Array listing the relations to count when querying.
     * @var array<int, string>
     */
    public array $withCounts = [];

    /**
     * Array listing the relations to return when querying.
     */
    public array $withRelations = [];

    /**
     * List of the Model attributes to apply search query on.
     * @var array<int, string>
     */
    public array $searchAttrs = [];

    /**
     * The datatable parent page url path.
     */
    public string $path = '/';

    #[Url( as : 'q')]
    public ?string $search = null;

    #[Url( as : 'sort_by')]
    public string $sortBy = 'created_at';

    #[Url( as : 'sort_order', keep: true)]
    public string $sortOrder = 'asc';

    #[Url]
    public int $length = 10;

    public function mount(Collection $_): void
    {
        if (!in_array($this->sortOrder, ['asc', 'desc'])) {
            $this->sortOrder = 'asc';
        }

        $this->length = Number::clamp($this->length, 10, 50);
    }

    protected function toogleSortOrder(): void
    {
        if ($this->sortOrder === 'asc') {
            $this->sortOrder = 'desc';
            return;
        }
        $this->sortOrder = 'asc';
    }

    public function sort(string $columnName): void
    {
        if ($this->sortBy === $columnName) {
            $this->toogleSortOrder();
            return;
        }

        $this->sortBy = $columnName;
        $this->toogleSortOrder();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Hook for child tables to add their own constraints to the query.
     */
    protected function filter(Builder $query): Builder
    {
        return $query;
    }

    #[Computed]
    public function items(): LengthAwarePaginator
    {
        return $this->model::query()
            ->when($this->search, fn($q) => $q->search($this->search, $this->searchAttrs))
            ->when(!empty($this->withRelations), fn($q) => $q->with($this->withRelations))
            ->when(!empty($this->withCounts), fn($q) => $q->withCount($this->withCounts))
            ->tap(fn($q) => $this->filter($q))
            ->orderBy($this->sortBy, $this->sortOrder)
            ->paginate($this->length)
            ->withQueryString()
            ->withPath($this->path);
    }
}
