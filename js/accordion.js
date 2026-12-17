$(function(){
	$("div.open").css("display","none");
	$("p.accordion-top").click(function(){
		if($("+div.open",this).css("display")=="none"){
			$("+div.open",this).slideDown();
			this.setAttribute("src", this.getAttribute("src").replace("_off.", "_on."));
		}
		else{
			this.setAttribute("src", this.getAttribute("src").replace("_on.", "_off."));
			$("+div.open",this).slideUp();
		}
	});
});

jQuery(function($){
	$(function(){
		$('.one').on('click', function() {
			if ($(this).prop('checked')){
				// 一旦全てをクリアして再チェックする
				$('.one01').prop('checked', false);
				$(this).prop('checked', true);
			}
		});
	});
});