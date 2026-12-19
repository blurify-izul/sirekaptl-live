if (typeof jQuery === 'undefined') {
  throw new Error('PassRequirements requires jQuery')
}

+(function ($) {

    $.fn.PassRequirements = function (options) {

        /*
         * TODO
         * ====
         * 
         * store regexes in variables so they can be used by users through string 
         * specifications,ex 'number', 'special', etc
         * 
         */
        var VcontainUppercase = 1;
        var VcontainLowercase = 1;
        var VcontainNumbers = 1;
        var VcontainSpecialChars = 1
        var Vminlength = 1;

        var defaults = {
           defaults: true
        };
        
        if(
            !options ||                     //if no options are passed                                  /*
            options.defaults == true ||     //if default option is passed with defaults set to true      * Extend options with default ones
            options.defaults == undefined   //if options are passed but defaults is not passed           */
        ){
            if(!options){                   //if no options are passed, 
                options = {};               //create an options object
            }
            defaults.rules = $.extend({
                minlength: {
                    text: "Minimal minLength karakter</span>",
                    minLength: 8,
                },
                containSpecialChars: {
                    text: "Minmal minLength spesial karakter",
                    minLength: 1,
                    regex: new RegExp('([^!,%,&,@,#,$,^,*,?,_,~])', 'g')
                },
                containLowercase: {
                    text: "Minimal minLength huruf kecil",
                    minLength: 1,
                    regex: new RegExp('[^a-z]', 'g')
                },
                containUppercase: {
                    text: "Minimal minLength huruf besar",
                    minLength: 1,
                    regex: new RegExp('[^A-Z]', 'g')
                },
                containNumbers: {
                    text: "Minimal minLength karakter angka",
                    minLength: 1,
                    regex: new RegExp('[^0-9]', 'g')
                }
            }, options.rules);
        }else{
            defaults = options;     //if options are passed with defaults === false
            //alert(defaults);
        }
        

        
        var i = 0;

        return this.each(function () {
            
            if(!defaults.defaults && !defaults.rules){
                console.error('You must pass in your rules if defaults is set to false. Skipping this input with id:[' + this.id + '] with class:[' + this.classList + ']');
                return false;
            }
            
            var requirementList = "";
            $(this).data('pass-req-id', i++);

            $(this).keyup(function () {
                var this_ = $(this);
                Object.getOwnPropertyNames(defaults.rules).forEach(function (val, idx, array) {
                    if (this_.val().replace(defaults.rules[val].regex, "").length > defaults.rules[val].minLength - 1) {
                        //this_.next('.popover').find('#' + val).css('text-decoration','line-through');   
                        $('#'+val).css('text-decoration','line-through'); 

                        if(val == "containUppercase")
                        {
                            VcontainUppercase = 0;
                        }

                        if(val == "containLowercase")
                        {
                            VcontainLowercase = 0;
                        }

                        if(val == "containNumbers")
                        {
                            VcontainNumbers = 0;
                        }

                        if(val == "containSpecialChars")
                        {
                            VcontainSpecialChars = 0;
                        }

                        if(val == "minlength")
                        {
                            Vminlength = 0;
                        }
                        var all = VcontainUppercase + VcontainLowercase + VcontainNumbers + VcontainSpecialChars + Vminlength;
                        if(all == 0)
                        {
                            $("#tombolSave").prop("disabled", false);
                        }
                        else{
                            
                            $("#tombolSave").prop("disabled", true);
                        }
                        //console.log(all);                   
                    } else {
                        //this_.next('.popover').find('#' + val).css('text-decoration','none');
                        $('#'+val).css('text-decoration','none'); 

                        if(val == "containUppercase")
                        {
                            VcontainUppercase = 1;
                        }

                        if(val == "containLowercase")
                        {
                            VcontainLowercase = 1;
                        }

                        if(val == "containNumbers")
                        {
                            VcontainNumbers = 1;
                        }

                        if(val == "containSpecialChars")
                        {
                            VcontainSpecialChars = 1;
                        }

                        if(val == "minlength")
                        {
                            Vminlength = 1;
                        }
                        var all = VcontainUppercase + VcontainLowercase + VcontainNumbers + VcontainSpecialChars + Vminlength;
                        if(all == 0)
                        {
                            $("#tombolSave").prop("disabled", false);
                        }
                        else{
                            
                            $("#tombolSave").prop("disabled", true);
                        }
                        //console.log(all);       
                    }

                })
            });

            Object.getOwnPropertyNames(defaults.rules).forEach(function (val, idx, array) {
                requirementList += (("<li id='" + val + "'>" + defaults.rules[val].text).replace("minLength", defaults.rules[val].minLength));
            })
            try{
            $(this).popover({
                title: 'Ketentuan Password',
                trigger: options.trigger ? options.trigger : 'focus',
                html: true,
                placement: options.popoverPlacement ? options.popoverPlacement : 'bottom',
                content: 'Password anda harus:<ul>' + requirementList + '</ul>'
                    //                        '<p>The confirm field is actived only if all criteria are met</p>'
            });
            }catch(e){
                throw new Error('PassRequirements requires Bootstraps Popover plugin');
            }
            $(this).focus(function () {
                $(this).keyup();
            });
        });
    };

}(jQuery));
