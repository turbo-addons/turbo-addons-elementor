;(function($){
	$(document).ready(function(){
		$('.trad-dismiss').on('click',function(){
			var url = new URL(location.href);
			url.searchParams.append('traddismissed',1);
			location.href= url;
		});
		$('.tinfo-hide').on('click',function(){
			var url = new URL(location.href);
			url.searchParams.append('tinfohide',1);
			location.href= url;
		});
	});
})(jQuery);