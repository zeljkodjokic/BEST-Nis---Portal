( function( $ ) {
$( document ).ready(function() {
$('#fratormenu').prepend('<div id="indicatorContainer"><div id="pIndicator"><div id="cIndicator"></div></div></div>');
    var activeElement = $('#fratormenu>ul>li:first');

    $('#fratormenu>ul>li').each(function() {
        if ($(this).hasClass('active')) {
            activeElement = $(this);
        }
    });


	var posLeft = activeElement.position().left;
	var elementWidth = activeElement.width();
	posLeft = posLeft + elementWidth/2 -6;
	if (activeElement.hasClass('has-sub')) {
		posLeft -= 6;
	}

	$('#fratormenu #pIndicator').css('left', posLeft);
	var element, leftPos, indicator = $('#fratormenu pIndicator');
	
	$("#fratormenu>ul>li").hover(function() {
        element = $(this);
        var w = element.width();
        if ($(this).hasClass('has-sub'))
        {
        	leftPos = element.position().left + w/2 - 12;
        }
        else {
        	leftPos = element.position().left + w/2 - 6;
        }

        $('#fratormenu #pIndicator').css('left', leftPos);
    }
    , function() {
    	$('#fratormenu #pIndicator').css('left', posLeft);
    });

	$('#fratormenu>ul').prepend('<li id="menu-button"><a>Meni</a></li>');
	$( "#menu-button" ).click(function(){
    		if ($(this).parent().hasClass('open')) {
    			$(this).parent().removeClass('open');
    		}
    		else {
    			$(this).parent().addClass('open');
    		}
    	});
});
} )( jQuery );
;