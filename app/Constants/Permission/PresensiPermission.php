<?php

namespace App\Constants\Permission;

class PresensiPermission
{
    public $FULL_ACCESS;
    // public $ADD_PIC_PRESENSI;
    function __construct()
    {
        $presensi_config = config('role_app.presensi');
        $this->FULL_ACCESS = $presensi_config[0];
        // $this->ADD_PIC_PRESENSI = $presensi_config[1];
    }
    function getAllAttributes()
    {
        return get_object_vars($this);
    }
}
