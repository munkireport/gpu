<div id="gpu-tab"></div>

<h2 data-i18n="gpu.clienttab"></h2>

<div id="gpu-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>

<script>
$(document).on('appReady', function(){
	$.getJSON(appUrl + '/module/gpu/get_data/' + serialNumber, function(data){
        // Update the badge with total GPU cores
        var totalCores = 0;
        $.each(data, function(i, d){
            if(d.num_cores){
                totalCores += parseInt(d.num_cores, 10) || 0;
            }
        });
        // Only show badge if there are cores
        if(totalCores > 0) {
            $('#gpu-cnt').text(totalCores);
        } else {
            $('#gpu-cnt').text('');
        }
        
        // Check if we have data
        if( data.length == 0 ){
            $('#gpu-msg').text(i18n.t('no_data'));
            return;
        }

        // Hide loading message
        $('#gpu-msg').text('');

        var fields = ['vendor', 'num_cores', 'hardware_raytracing', 'neural_accelerators',
            'neural_engine_cores', 'max_working_set', 'metal_version', 'metal_family', 'vram',
            'pcie_width', 'slot_name', 'device_id', 'gmux_version', 'efi_version',
            'revision_id', 'rom_revision'];
        var booleanFields = ['hardware_raytracing', 'neural_accelerators'];
        var tooltips = {
            hardware_raytracing: 'gpu.hardware_raytracing_tooltip',
            neural_accelerators: 'gpu.neural_accelerators_tooltip',
            neural_engine_cores: 'gpu.neural_engine_cores_tooltip',
            max_working_set: 'gpu.max_working_set_tooltip',
            metal_family: 'gpu.metal_family_tooltip'
        };

        var $scope = $('#gpu-tab');

        $.each(data, function(i, d){
            var $tbody = $('<tbody>');

            $.each(fields, function(j, prop){
                var value = d[prop];
                if (value === '' || value === null || value === undefined) {
                    return;
                }
                if (prop == 'num_cores' && parseInt(value, 10) === 0) {
                    return;
                }
                var $td = $('<td>');
                if (booleanFields.indexOf(prop) !== -1) {
                    var enabled = parseInt(value, 10) === 1;
                    $td.append($('<span>')
                        .addClass(enabled ? 'label label-success' : 'label label-default')
                        .text(enabled ? i18n.t('yes') : i18n.t('no')));
                } else if (prop == 'max_working_set') {
                    $td.text(fileSize(value, 1));
                } else {
                    $td.text(value);
                }

                var $th = $('<th>').text(i18n.t('gpu.' + prop));
                if (tooltips[prop]) {
                    $th.append(' ').append($('<i>')
                        .addClass('fa fa-info-circle text-muted')
                        .attr('data-toggle', 'tooltip')
                        .attr('data-placement', 'top')
                        .attr('title', i18n.t(tooltips[prop])));
                }
                $tbody.append($('<tr>').append($th).append($td));
            });

            var $heading = $('<h4>')
                .append($('<i>').addClass('fa fa-desktop'))
                .append(document.createTextNode(' ' + (d.model || i18n.t('unknown'))));

            $scope
                .append($heading)
                .append($('<div style="max-width:440px;">')
                    .addClass('table-responsive')
                    .append($('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($tbody)));
        });

        $scope.find('[data-toggle="tooltip"]').tooltip({
            placement: 'top',
            container: 'body'
        });
	});
});
</script>
