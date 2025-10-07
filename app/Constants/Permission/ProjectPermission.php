<?php

namespace App\Constants\Permission;

class ProjectPermission
{
    // const ADD_CLIENT = config('role_app.project')[0];
    public $ADD_CLIENT;
    public $UPDATE_CLIENT;
    public $NEW_PROJECT;
    public $UPDATE_PROJECT;
    public $ADD_FILE_PHOTO;
    public $FULL_ACCESS_CREATE;
    public $FULL_ACCESS_UPDATE;
    public $DESTROY;
    public $READ;
    public $READ_SUMMARY_PLAN;
    public $READ_SUMMARY_EXECUTION;
    public $APPROVE_REGISTER_PROJECT;
    public $UPDATE_STATUS;
    function __construct()
    {
        $this->ADD_CLIENT = config('role_app.project')[0];
        $this->UPDATE_CLIENT = config('role_app.project')[1];
        $this->NEW_PROJECT = config('role_app.project')[2];
        $this->UPDATE_PROJECT = config('role_app.project')[3];
        $this->ADD_FILE_PHOTO = config('role_app.project')[4];
        $this->FULL_ACCESS_CREATE = config('role_app.project')[5];
        $this->FULL_ACCESS_UPDATE = config('role_app.project')[6];
        $this->DESTROY = config('role_app.project')[7];
        $this->READ = config('role_app.project')[8];
        $this->UPDATE_STATUS = config('role_app.project')[9];
        $this->READ_SUMMARY_PLAN = config('role_app.project')[10];
        $this->READ_SUMMARY_EXECUTION = config('role_app.project')[11];
        $this->APPROVE_REGISTER_PROJECT = config('role_app.project')[12];

    }
    function getAllAttributes()
    {
        return get_object_vars($this);
    }
}
