<?php

namespace App\Constants\Permission;

class InvoicePermission
{
    public $READ;

    function __construct()
    {
        $ganttConfig = config('role_app.invoice');

        $this->READ = $ganttConfig[0];
    }
}
