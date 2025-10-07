<?php

namespace App\Constants\Permission;

class OperationalPermission
{
    public $FULL_ACCESS_CREATE;
    public $FULL_ACCESS_UPDATE;
    public $DESTROY;
    public $READ;
    public $ADD_PIC_OPERATIONAL;
    public $APPROVAL;
    function __construct()
    {
        $operational_config = config('role_app.operational');
        $this->FULL_ACCESS_CREATE = $operational_config[0];
        $this->FULL_ACCESS_UPDATE = $operational_config[1];
        $this->DESTROY = $operational_config[2];
        $this->READ = $operational_config[3];
        $this->ADD_PIC_OPERATIONAL = $operational_config[4];
        $this->APPROVAL = $operational_config[5];
    }
    function getAllAttributes()
    {
        return get_object_vars($this);
    }
}
