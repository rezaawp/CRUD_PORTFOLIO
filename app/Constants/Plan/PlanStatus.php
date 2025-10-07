<?php

namespace App\Constants\Plan;

class PlanStatus
{
    const LISTING = "LISTING";
    const PROGRESS = "PROGRESS";
    const QC = "QC";
    const REVISION = "REVISION";
    const DONE = "DONE";

    static function getStatuses(): array
    {
        $oClass = new \ReflectionClass(__CLASS__);

        $data = [];
        foreach ($oClass->getConstants() as $const_name => $value) {
            array_push($data, $value);
        }

        return $data;
        // return $oClass->getConstants();
    }
}
