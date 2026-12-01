<?php

namespace App\Http\Requests\Announcements;

use Override;

class UpdateRequest extends StoreRequest
{
    #[Override]
    protected function targetModal(): string
    {
        return 'update-form-modal-' . $this->announcement;
    }
}
