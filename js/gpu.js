var formatGpuYesNo = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        val = col.text();
    if (val === '1') {
        col.empty().append($('<span>').addClass('label label-success').text(i18n.t('yes')));
    } else if (val === '0') {
        col.empty().append($('<span>').addClass('label label-default').text(i18n.t('no')));
    }
}

var formatGpuCores = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        val = col.text();
    if (val === '0') {
        col.text('');
    }
}

var formatGpuWorkingSet = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        val = col.text();
    if (val !== '') {
        col.text(fileSize(val, 1));
    }
}

function gpuPrefixedFilter(colNumber, d, prefix, exact) {
    if (d.search.value.indexOf(prefix) !== 0) {
        return;
    }
    var value = d.search.value.substring(prefix.length);
    d.columns[colNumber].search.value = exact ? ('= ' + value) : value;
    d.search.value = '';
}

var gpu_vendor_filter = function(colNumber, d){
    gpuPrefixedFilter(colNumber, d, 'gpu_vendor=', false);
}

var gpu_num_cores_filter = function(colNumber, d){
    gpuPrefixedFilter(colNumber, d, 'gpu_num_cores=', true);
}

var gpu_metal_version_filter = function(colNumber, d){
    gpuPrefixedFilter(colNumber, d, 'gpu_metal_version=', false);
}

var gpu_neural_engine_filter = function(colNumber, d){
    gpuPrefixedFilter(colNumber, d, 'gpu_neural_engine=', true);
}

var gpu_hardware_raytracing_filter = function(colNumber, d){
    if (d.search.value === 'gpu_hardware_raytracing_yes') {
        d.columns[colNumber].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value === 'gpu_hardware_raytracing_no') {
        d.columns[colNumber].search.value = '= 0';
        d.search.value = '';
    }
}

var gpu_neural_accelerators_filter = function(colNumber, d){
    if (d.search.value === 'gpu_neural_accelerators_yes') {
        d.columns[colNumber].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value === 'gpu_neural_accelerators_no') {
        d.columns[colNumber].search.value = '= 0';
        d.search.value = '';
    }
}
