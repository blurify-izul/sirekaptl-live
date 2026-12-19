jQuery.fn.extend({
  IconSelectBox: function ( img ) {
    
    if ( !this.prop('id') ) {
      console.error('Element id not found!');
      return;
    }
    var blank_icon = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAAKwwAACsMBNCkkqwAAABZ0RVh0Q3JlYXRpb24gVGltZQAwNi8xMC8yM+tSyNIAAAAcdEVYdFNvZnR3YXJlAEFkb2JlIEZpcmV3b3JrcyBDUzbovLKMAAACP0lEQVRoge3Yu2tUQRSA8d/VBHwHC0EQMT5AsNBCtLawEmvxH3BA0dJGEMHSykaFA1YBKyuxshAjKIg2phJsLCTaKD7wAYlZi10xrBtc78yaS7hfszv7OGe+O4975ladTsdKYNVyd6AUrUjTaEWaRivSNMZKB4yI1biI7biUUnpdOscgio5IRIzjLI5iL85HxETJHEtRemptw/FF7YM4XDjHQEqLVPgx4hwDKZ2k40+R/vZIGMXVqkYQ86+smO33f4jM/4cc5e8jfSxgV0R0MJtSeglVVSl9DqpKBoyISVzHpt5HC36P+kfcwlasxlRK6U2p3KMekcVTdwKnF7UnI+IC1qSU3uYmGoXIsEO8H9cwHhEPcSOlVHurzhKJiAqTmOvVVB3/toHs6L2exDpcqduX2rtWRIzhHKZwMyKO4ZvuuqjDkbp9IW/7PY8TvffrdaV2413NeN8y+pI1tQ72tTfgjK5UHbIqgpwRuYz3fR3ZiS2GX/DFqC2SUprB9ICvKvWublaVkVui3Femuu3ge06AXJEZPM+MQVfkSU6ALJHeDexOTowen3E3J0CJ6vcBnmXGeIFXOQGyRVJK87iKTxlh7qWU5nL6Uaz6jYh92IM5w12gBYzjK6ZzRUoWjd+xWVdk2O13DBt1b6IfcpKXFDmEUzX/+1SmSMmjbt05WuQpS0mR93//yUA+6q6TLEpOrUd4jAP40vtsqbXy69yyFrcxm5u86Jl9OWmfazWNVqRptCJNoxVpGq1I02hFmsZPuj1/cyHsfKIAAAAASUVORK5CYII=";
    var defaultSelect = '#'+this.prop('id');
    var optionArray = [];
    // convert id to class if id given as selector
    var prefix_class = defaultSelect.replace('#', '.');

    var createElements = function () {
      var btn_select = extractText ( defaultSelect );

      var button = document.createElement('button');
      button.classList = btn_select +'-select-box';
      button.type = "button";
      var div = document.createElement('div');
      div.classList = btn_select +'-b';
    
      var ul = document.createElement('ul');
      ul.classList = btn_select +'-a';
    
      $(div).append(ul);
    
      $(button).insertAfter(defaultSelect);
    
      $(div).insertAfter(button);
    };

    var getStorage = function () {
      var lastSelected = localStorage.getItem(extractText (prefix_class) + '-curr');
  
      if (lastSelected) {
        //find an item with value of lastSelected
        
        $(prefix_class +'-select-box').html(lastSelected + ' <i data-arrow="true" class="fa fa-angle-down"></i>');
        var val = $(prefix_class +'-select-box').find('[data-value]').data('value');
        
        $(defaultSelect).val(val);
      } else {
        $(prefix_class +'-select-box').html(optionArray[0] + ' <i data-arrow="true" class="fa fa-angle-down"></i>');
        var val = $(optionArray[0]).find('[data-value]').data('value');
        
        $(defaultSelect).val(val);
      }
    };

    var extractText = function () {
      return defaultSelect.indexOf('#') > -1 ? defaultSelect.replace('#', '') : defaultSelect.replace('.', '');
    };

    var addCss = function () {
      const head = document.querySelector('head');
      const css = prefix_class + '-a {' +
                            'padding-left: 0px;' +
                            'background: rgb(239, 239, 239);' +
                            'margin-bottom: 0px;' +
                            'width: 95%;'+
                            'border: 1px solid rgb(205, 207, 213);' +
                          '}' +
    
                          prefix_class + '-a img, ' + prefix_class + '-select-box img{' +
                            'width: 32px !important;' +
                            'border-radius: 50% !important;' +
                          '}' +
    
                          prefix_class + '-a li{' +
                            'list-style: none;' +
                            'padding: 0px;' +
                            'text-align: left !important;' +
                          '}' +
    
                          prefix_class + '-a li:not(:last-child){' +
                              'border-bottom: 1px solid #dcd6d6;' +
                          '}' +
    
                          prefix_class + '-a li:hover{' +
                            'background-color: #F4F3F3;' +
                          '}' +
    
                          prefix_class + '-a li img {' +
                            'margin: 5px;' +
                          '}' +
    
                          prefix_class + '-a li span, ' + prefix_class + '-select-box li span {' +
                            'margin-left: 10px;' +
                          '}' +
    
                          prefix_class + '-b {' +
                              'position: absolute;' +
                              'display: none;' +
                              'width: 100%;' +
                              'border: 1px solid rgb(239, 239, 239);' +
                              'z-index: 9999;' +
                          '}' +
    
                          prefix_class + '-select-box {' +
                              'display: flex;' +
                              'align-items: center;' +
                              'position: relative;' +
                              'width: 100%;' +
                              '/*height: 34px;*/' +
                              'border-radius: 0.25rem;' +
                              'background-color: rgb(239, 239, 239);' +
                              'border: 1px solid rgb(205, 207, 213);' +
                          '}' +
    
                          prefix_class + '-select-box i {' +
                              'font-size: .8125rem;' +
                              'top: 10%;' + 
                              'position: relative;' +
                          '}' +
    
                          prefix_class + '-select-box li i {' +
                            'font-size: .8125rem;' +
                          '}' +
    
                        prefix_class + '-select-box li {' +
                          'display: flex;' +
                          'align-items: center;' +
                          'list-style: none;' +
                          'float: left;' +
                          'padding-bottom: 0px;' +
                          'width: 95%;' +
                          'text-align: left;' +  
                        '}' +
    
                      prefix_class + '-select-box li {' +
                          'font-size: .8125rem;' +
                          'line-height: 20px;' +
                          'font-weight: 400;' +
                          'color: #0F1821;' +
                          'cursor: pointer;' +
                      '}' +
    
                      prefix_class + '-select-box:hover li {' +
                        'margin-left: 0px;' +
                      '}' +
    
                      prefix_class + '-select-box:hover {' + 
                        'background-color: #F4F3F3;' + 
                        'border: 1px solid transparent;' +
                        'box-shadow: inset 0 0px 0px 1px #ccc;' +
                      '}' +
    
                      prefix_class + '-select-box:focus {' +
                        'outline:none;' +
                      '}';
    
      
      $(head).append('<style> '+ css +' </style>');
    
    }; 

    $(defaultSelect).hide();

    $( defaultSelect+' option' ).each( function() {
      var text = this.innerText;
      var value = this.value;
      var icon = $(this).data("icon");

      if(icon.includes(' '))
      {
        var iconEl = "<i class='"+icon+"' style='padding:12px; '></i>";
      }
      else{
        if(icon !==""){
          var iconEl = img ? '<img src="'+ icon 
          +'" alt="icon" data-value="'+ value +'"/>' 
          : '<i class="'+ icon 
          +'" data-value="'+ value +'"></i>';
        }
        else{
          var iconEl = img ? '<img src="'+ blank_icon 
          +'" alt="icon" data-value="'+ value +'"/>' 
          : '<i class="'+ icon 
          +'" data-value="'+ value +'"></i>';
        }
      }      
      
  
      var item = '<li>'+ iconEl +' <span>'+ text +'</span></li>';
      optionArray.push(item);
    })
    
    createElements ();
    addCss();
    
    //console.log(optionArray);
    $(prefix_class +'-a').html(optionArray);
  
    getStorage ();
  
    //change button stuff on click
    $(prefix_class +'-a li').click( function() {
      var icon = img ? $(this).find('img').attr("src") : $(this).find('i').attr("class");
      var value = img ? $(this).find('img').data('value') : $(this).find('i').data('value');
      var text = this.innerText;      
  
      var iconEl = img ? '<img src="'+ icon
      +'" alt="icon" data-value="'+ value +'"/>' 
      : '<i class="'+ icon
      +'" data-value="'+ value +'"></i>';
  
      var item = '<li>'+ iconEl + ' <span> ' + text + ' </span>' +'</li>';
  
      $(prefix_class +'-select-box').html(item + '<i data-arrow="true" class="fa fa-angle-down"></i>');
      
      $(defaultSelect).val(value);
      $(prefix_class +'-b').toggle();
  
      localStorage.setItem( extractText( prefix_class ) +'-curr', item);
    });
  
    $(prefix_class +'-select-box').click(function(){
      var cls = $(this).find('[data-arrow]').attr('class');
      if(cls === "fa fa-angle-up") {
          $(this).find('[data-arrow]').attr('class', 'fa fa-angle-down');
      } else {
          $(this).find('[data-arrow]').attr('class', 'fa fa-angle-up');
      }
     
      $(prefix_class +'-b').toggle();
    });

  }
})