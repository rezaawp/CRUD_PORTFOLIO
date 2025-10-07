<?php

namespace App\Constants\Permission;

class ExecutionPermission
{
    public $SET_DATE;
    public $SET_END_DATE;
    public $ADD_PIC_EXECUTION;
    public $ADD_FILE;
    public $SET_NOTES;
    public $SET_REALIZATION;
    public $SET_PIC_EACH_TASK;
    public $SET_VALUE_ADENDUM;
    public $ADD_ADENDUM_TASK;
    public $READ;
    public $DESTROY;
    // public $FULL_ACCESS_UPDATE;
    function __construct()
    {
        $executionConfig = config('role_app.execution');
        $this->SET_DATE = $executionConfig[0];
        $this->SET_END_DATE = $executionConfig[1];
        $this->ADD_PIC_EXECUTION = $executionConfig[2];
        $this->ADD_FILE = $executionConfig[3];
        $this->SET_NOTES = $executionConfig[4];
        $this->SET_REALIZATION = $executionConfig[5];
        $this->SET_PIC_EACH_TASK = $executionConfig[6];
        $this->SET_VALUE_ADENDUM = $executionConfig[7];
        $this->ADD_ADENDUM_TASK = $executionConfig[8];
        $this->READ = $executionConfig[9];
        $this->DESTROY = $executionConfig[10];
    }
    function getAllAttributes() {
        return get_object_vars($this);
    }
}
