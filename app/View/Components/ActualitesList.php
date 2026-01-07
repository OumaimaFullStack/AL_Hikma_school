<?php

namespace App\View\Components;

use App\Models\Actualite;
use Illuminate\View\Component;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ActualitesList extends Component
{
    public ?int $limit;
    public ?int $paginate;
    public string $cols;

    /** @var Collection|LengthAwarePaginator */
    public $actualites;

    public function __construct($limit = null, $paginate = null, $cols = 'lg:grid-cols-3')
    {
        $this->limit = $limit ? (int) $limit : null;
        $this->paginate = $paginate ? (int) $paginate : null;
        $this->cols = $cols;

        $q = Actualite::query()->latest('id');

        if ($this->paginate) {
            $this->actualites = $q->paginate($this->paginate);
        } else {
            if ($this->limit) $q->limit($this->limit);
            $this->actualites = $q->get();
        }
    }

    public function render()
    {
        return view('components.actualites-list');
    }
}
