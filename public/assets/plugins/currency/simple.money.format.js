(function ($) {
	$.fn.simpleMoneyFormat = function(locale, decimal) {
		this.each(function(index, el) {		
			var elType = null; // input or other
			var value = null;
			// get value
			if($(el).is('input') || $(el).is('textarea')){
				value = $(el).val().replace(/,/g, '');
				elType = 'input';
			} else {
				value = $(el).text().replace(/,/g, '');
				elType = 'other';
			}
			// if value changes
			$(el).on('paste keyup', function(){
				value = $(el).val().replace(/,/g, '');
				formatElement(el, elType, value, locale, decimal); // format element
			});
			formatElement(el, elType, value, locale, decimal); // format element
		});
		function formatElement(el, elType, value, locale, decimal){
			var separator = '.';
			if(locale === "id-ID")
			{
				separator = ',';
			}
			var result = '';
			var valueArray = value.split('');
			var resultArray = [];
			var counter = 0;
			var temp = '';
			for (var i = valueArray.length - 1; i >= 0; i--) {
				temp += valueArray[i];
				counter++
				if(counter == 3){
					resultArray.push(temp);
					counter = 0;
					temp = '';
				}
			};
			if(counter > 0){
				resultArray.push(temp);				
			}
			for (var i = resultArray.length - 1; i >= 0; i--) {
				var resTemp = resultArray[i].split('');
				for (var j = resTemp.length - 1; j >= 0; j--) {
					result += resTemp[j];
				};
				if(i > 0){
					result += separator;
				}
			};
			if(elType == 'input'){
				$(el).val(result);
			} else {
				$(el).empty().text(result);
			}

			
			$(el).on('blur', () => {
				result = Number(value).toLocaleString(locale, {minimumFractionDigits: decimal});				
				if(elType == 'input'){
					$(el).val(result);
				} else {
					$(el).empty().text(result);
				}				
			});		
			
			
		}
	};
}(jQuery));

(function(){
	$.fn.moneyFormat = function(locale, decimal)
	{
		this.each(function(index, el) {		
			var value = $(el).val().replace(/,/g, '');
			var result = Number(value).toLocaleString(locale, {minimumFractionDigits: decimal});				
			$(el).val(result);	
		});
	}
}(jQuery));