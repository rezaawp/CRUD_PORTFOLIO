<?php

namespace App\Constants\Permission;

class PlanPermission
{
    public $ADD_TASK;
    public $SET_START_DATE;
    public $SET_END_DATE;
    public $ADD_PIC_PLAN;
    public $SET_FILE;
    public $SET_NOTES;
    public $DELETE;
    public $FULL_ACCESS_CREATE;
    public $FULL_ACCESS_UPDATE;
    public $DESTROY;
    public $READ;
    public $SET_STATUS;
    function __construct()
    {
        $configPlan = config('role_app.plan');
        $this->ADD_TASK = $configPlan[0];
        $this->SET_START_DATE = $configPlan[1];
        $this->SET_END_DATE = $configPlan[2];
        $this->ADD_PIC_PLAN = $configPlan[3];
        $this->SET_FILE = $configPlan[4];
        $this->SET_NOTES = $configPlan[5];
        $this->DELETE = $configPlan[6];
        $this->FULL_ACCESS_CREATE = $configPlan[7];
        $this->FULL_ACCESS_UPDATE = $configPlan[8];
        // $this->DESTROY = $configPlan[9];
        $this->READ = $configPlan[10];
        $this->SET_STATUS = $configPlan[11];
    }

    function getAllAttributes() {
        return get_object_vars($this);
    }
}
