<?php

namespace App\Commands;

class Delete extends Remove
{
    protected $hidden = true;

    public function configure(): void
    {
        parent::configure();
        $this->setName('delete');
    }
}
