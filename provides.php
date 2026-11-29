<?php

return array(
    'client_tabs' => array(
        'gpu-tab' => array('view' => 'gpu_tab', 'i18n' => 'gpu.clienttab', 'badge' => 'gpu-cnt'),
    ),
    'listings' => array(
        'gpu' => array('view' => 'gpu_listing', 'i18n' => 'gpu.clienttab'),
    ),
    'reports' => array(
        'gpu_report' => array('view' => 'gpu_report', 'i18n' => 'gpu.reporttitle'),
    ),
    'widgets' => array(
        'gpu_model' => array('view' => 'gpu_model_widget'),
        'gpu_vendor' => array('view' => 'gpu_vendor_widget'),
        'gpu_num_cores' => array('view' => 'gpu_num_cores_widget'),
        'gpu_metal_support' => array('view' => 'gpu_metal_support_widget'),
        'gpu_neural_engine' => array('view' => 'gpu_neural_engine_widget'),
        'gpu_hardware_raytracing' => array('view' => 'gpu_hardware_raytracing_widget'),
        'gpu_neural_accelerators' => array('view' => 'gpu_neural_accelerators_widget'),
    ),
);
