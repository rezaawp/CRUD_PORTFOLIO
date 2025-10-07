<?php

return [
    // JANGAN PERNAH MERUBAH URUTAN PERMISSION JIKA TIDAK INGIN APLIKASI NYA ERROR !
    // Kalau mau menambahkan permission boleh, tapi jangan lupa di bikin constant nya ya..
    'project' => [
        'project_menambahkan_client', // ADD_CLIENT
        'project_mengatur_client', // UPDATE_CLIENT
        'project_menambahkan_project', // NEW_PROJECT
        'project_mengatur_project', // UPDATE_PROJECT
        'project_menambahkan_file_foto', // ADD_FILE_PHOTO
        'project_full_access_create',
        'project_full_access_update', // PELAKSANAAN
        'project_destroy',
        'project_read',
        'project_mengatur_status', // PELAKSANAAN
        'project_read_summary_pic_plan', // PERENCANAAN
        'project_read_summary_pic_execution', // PERENCANAAN
        'project_approve_register_project'
    ],
    'plan' => [
        'plan_menambahkan_task_pekerjaan_perencanaan', // ADD_TASK (INPUT ADD / UPDATE)
        'plan_mengatur_start_date', // SET_START_DATE (INPUT DI ADD / UPDATE)
        'plan_mengatur_deadline_task', // SET_END_DATE // (INPUT DI ADD / UPDATE)
        'plan_menambahkan_tim_project_perencanaan', // ADD_PIC_PLAN (TOMBOL SET PIC PERENCANAAN DI BERANDA DETAIL PROJECT)
        'plan_menambahkan_file_task', // SET_FILE (INPUT DI ADD / UPDATE)
        'plan_mengatur_catatan', // SET_NOTES (INPUT DI ADD / UPDATE)
        'plan_menghapus_task', // DELETE (TOMBOL)
        'plan_full_access_create', // (TOMBOL)
        'plan_full_access_update', // (TOMBOL EDIT)
        // 'plan_destroy', // (TOMBOL)
        '',
        'plan_read', // (TOMBOL DI MENU DETAIL PROJECT)
        'plan_mengatur_status' // SET_STATUS (INPUT DI UPDATE)
    ],
    'rab' => [
        'rab_full_access_create', // (TOMBOL)
        'rab_full_access_update', // (TOMBOL)
        'rab_destroy', // (TOMBOL)
        'rab_read', // (TOMBOL)
        'rab_mengatur_pic_pada_masing_masing_rab',
        'rab_mengatur_volume_pada_masing_masing_rab'
    ],
    'execution' => [
        'execution_mengatur_start_date', // SET_DATE (INPUT DI ADD / UPDATE)
        'execution_mengatur_deadline_task', // SET_END_DATE (INPUT DI ADD / UPDATE)
        'execution_menambahkan_tim_project_pelaksanaan', // ADD_PIC_EXECUTION (TOMBOL SET PIC PELAKSANAAN DI BERANDA DETAIL PROJECT)
        'execution_menambahkan_file_task', // ADD_FILE (INPUT DI ADD / UPDATE)
        'execution_mengatur_catatan', // SET_NOTES (INPUT DI ADD / UPDATE)
        'execution_update_realisasi', // SET_REALITATION (TOMBOL DI TABLE)
        // pelaksanaan PIC yang sekarang masih di ambil dari perencanaan. tapi data nya udah beda table
        'execution_menentukan_pic_supervisor_pada_setiap_pekerjaan', // SET_PIC_EACH_TASK (INPUT DI ADD / UPDATE)
        'execution_manambahkan_nilai_adendum', // SET_VALUE_ADENDUM (INPUT VOLUME DAN HARGA DI ADD / UPDATE)
        'execution_menambahkan_pekerjaan_adendum', // ADD_ADENDUM_TASK (TOMBOL Add Pelaksana)

        'execution_read',
        'execution_destroy'
    ],
    'operational' => [
        'operational_menambahkan_operasional', // FULL_ACCESS_CREATE
        'operational_mengatur_operasional', // FULL_ACCESS_UPDATE
        'operational_destroy',
        'operational_read',
        'operational_add_pic',
        'operational_approval'
    ],
    'worker' => [
        'worker_menambahkan_tim_pekerja', // FULL_ACCESS_CREATE

        'worker_mengatur_tim_pekerja', // FULL_ACCESS_UPDATE,
        'worker_destroy',
        'worker_read',
        'worker_menambahkan_pic_project_pekerja' // ADD_PIC_WORKER // (tombol di beranda detail project)
    ],
    'presensi' => [
        'presensi_full_access',
    ],
    'gantt chart' => [
        'gantt_chart_read'
    ],
    'invoice' => [
        'invoice_read'
    ]
];
