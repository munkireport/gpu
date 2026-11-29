	<div class="col-lg-4 col-md-6">
	<div class="panel panel-default" id="gpu-models-widget">
		<div class="panel-heading" data-toggle="tooltip" data-placement="top" data-i18n="[title]gpu.widget_tooltip">
			<h3 class="panel-title"><i class="fa fa-desktop"></i>
			    <span data-i18n="gpu.widgettitle"></span>
			    <list-link data-url="/show/listing/gpu/gpu"></list-link>
			</h3>
		</div>
		<div class="list-group scroll-box"></div>
	</div><!-- /panel -->
</div><!-- /col -->

<script>
$(document).on('appReady', function() {
	$('#gpu-models-widget .panel-heading[data-toggle="tooltip"]').tooltip({
		placement: 'top',
		container: 'body'
	});
});

$(document).on('appUpdate', function(e, lang) {
	
	var box = $('#gpu-models-widget div.scroll-box');
	
	$.getJSON( appUrl + '/module/gpu/get_gpu_models', function( data ) {
		
		box.empty();
		if(data.length){
			$.each(data, function(i,d){
				box.append($('<a>')
					.addClass('list-group-item')
					.attr('href', appUrl + '/show/listing/gpu/gpu/#' + mr.listingPhraseHash(d.model))
					.text(d.model)
					.append($('<span>').addClass('badge pull-right').text(d.count)));
			});
		}
		else{
			box.append($('<span>').addClass('list-group-item').text(i18n.t('gpu.nogpu')));
		}
	});
});	
</script>
