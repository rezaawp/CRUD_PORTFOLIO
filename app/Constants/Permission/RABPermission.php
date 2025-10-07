<?php

namespace App\Constants\Permission;

class RABPermission
{
    public $FULL_ACCESS_CREATE;
    public $FULL_ACCESS_UPDATE;
    public $DESTROY;
    public $READ;
    public $SET_PIC;
    public $MENGATUR_VOLUME;

    function __construct()
    {
        $config = config('role_app.rab');
        $this->FULL_ACCESS_CREATE = $config[0];
        $this->FULL_ACCESS_UPDATE = $config[1];
        $this->DESTROY = $config[2];
        $this->READ = $config[3];
        $this->SET_PIC = $config[4];
        $this->MENGATUR_VOLUME = $config[5];
    }
    function getAllAttributes() {
        return get_object_vars($this);
    }
}
