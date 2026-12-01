<?php
namespace App\Livewire\Elements\Admin;

use App\Models\Announcement;

class AnnouncementsTable extends DataTable
{
    public string $model = Announcement::class;
    public string $path  = '/admin/announcements';

    public array $columns = [
        'message'    => ['name' => 'Message'],
        'starts_at'  => ['name' => 'Période', 'sortable' => true],
        'is_active'  => ['name' => 'Statut', 'sortable' => true],
        'created_at' => ['name' => 'Ajouté le', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['message'];

    public function render()
    {
        return view('livewire.elements.admin.announcements-table');
    }
}
