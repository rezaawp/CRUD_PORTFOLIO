<?php

namespace App\Constants\Permission;

class GanttChartPermission
{
    public $READ;

    function __construct()
    {
        $ganttConfig = config('role_app.gantt chart');

        $this->READ = $ganttConfig[0];
    }
}
