/**
 * VCMS javascript framework. All script that are common use should be here.
 * This file need to use together with jquery.
 * @since 7.4.1
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
/**
 * Checking if JQuery is loaded and declare some global functions using Jquery.
*/
window.onload = function() {
    if (!window.jQuery) {
        console.log("Jquery is not included. Please include it before using this script to have full VCMS' Javasript functions.");
    }
    else {
        /**
        * Jquery global action
        */
        $('.vs-back').click(function(e) {
          window.history.back();
          e.preventDefault();
        });
    }
}
// Just for saving which select2 is openning to create tag
var $openingSelect2 = null;
$('body').on('select2:open','select', function (e) {
    // select2 is opened, handle event
    $openingSelect2 = $(this);
});
$('body').on('select2:closing','select', function (e) {
    // select2 is opened, handle event
    if($vsSystem.isFunction($(this).data('closing-callback'))) {
        $vsSystem.call($(this).data('closing-callback'));
    }
});
// Make select2 auto open when focused
$(window).keyup(function(e){
    if(e.keyCode == 9) {
        var $focused = $(':focus');
        if($focused.hasClass('select2-selection')) {
            $focused.parents('tr').find('.warehouse-product-unit').each(function(){
                $(this).select2('open');
            });
        }
    }
});

/**
 * Admin JS Library
 * @type {Object}
 */
$vsAdmin = {
    unblockPage: function()
    {
        $.unblockUI();
    },
    blockPage: function($msg = '<h1>Processing...</h1>') {
        $.blockUI({
            message: $msg,
            baseZ: 999999,
            css: {
                paddingBottom: '15px'
            }
        });
    },
    getPositionByContainer: function($object, $container) {
        var $containerOffset = $container.offset();
        var $relX = $object.pageX - $containerOffset.left;
        var $relY = $object.pageY - $containerOffset.top;

        return { x: $relX, y: $relY };
    },
    /**
     * Get position of an object on window.
     * @param  {object} $object
     * @return {object} - Position x and y.
     */
    getPosition: function($object) {
       var $relX = $object.pageX;
       var $relY = $object.pageY;
       return { x: $relX, y: $relY };
    },
    /**
     * Copy a content to clipboard. This function does not work with Async data.
     * @param  {String} $content - Content to copy to clipboard.
     */
    copyToClipboard: function($content) {
        var $temp = $("<textarea>");
        $('body').append($temp);
        $temp.val($content).select();
        document.execCommand("copy");
        $temp.remove();
    },
    makeSelectOnEnter: function() {
        $('body').on('keyup', '.select2-search__field', function(e) {
            if(e.keyCode !== 13) return;
            // Get its option
            var $select2Options = $openingSelect2.data('select2').options.options;
            if($select2Options.tags === false) return;

            $openingSelect2.html('')
            .append('<option value="'+$(this).val()+'">'+$(this).val()+'</option>')
            .trigger('change').select2('close');

            $openingSelect2 = null;
        });
    },
    initSelect: function() {
        // Global loading before window onload
        $('.select2, .vs-select').select2({
            language: 'vi',
            tags: true
        });
    },
    initCheck: function() {
        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
            checkboxClass: 'icheckbox_minimal-blue',
            radioClass: 'iradio_minimal-blue'
        });
    },
    /**
     * Initialize iCheck check all for a form.
     * @param  {String} $formId       - Id of form.
     * @param  {String} $chkAllId     - Id of check all checkbox.
     * @param  {String} $chkItemClass - Class of item checkbox.
     */
    initCheckAll: function($formId, $chkAllId, $chkItemClass) {
        var $checkAll = $($chkAllId);
        var $checkItems = $($formId + ' ' + $chkItemClass);

        $checkAll.on('ifChecked ifUnchecked', function($event) {
            if ($event.type == 'ifChecked') {
                $checkItems.iCheck('check');
            } else {
                $checkItems.iCheck('uncheck');
            }
        });
    },
    hideMessage: function() {
        $('.ajax-message').hide('slow');
    },
    showSuccess: function($message, $title) {
        $('#ajax-success-msg').html($message);
        $('#ajax-success').show('slow');
    },
    showInfo: function($message, $title) {
        $('#ajax-info-msg').html($message);
        $('#ajax-info').show('slow');
    },
    /**
     * Show error box.
     * @param  {String} $message
     * @param  {String} $title
     */
    showError: function($message, $title) {
        $('#ajax-error-msg').html($message);
        $('#ajax-error').show('slow');
    },
    tabs: function($selector) {
        $selector.on('show.bs.tab','.nav-tabs a[data-toggle="tab"]', function (e) {
            var $url = $(this).attr("href"); // the remote url for content
            var $target = $($(this).data("target")); // the target pane
            var $tab = $(this); // this tab

            // ajax load from data-url
            if($tab.data('loaded') == true) return;

            $vsAdmin.post($url,{
                success: function($response) {
                    $target.append($response.html);
                    $tab.data('loaded',true);
                },
                fail: function($response) {
                    var $errorBox = $('<div class="alert alert-danger alert-dismissible" style="display: none">'
                        +'<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'
                        +'<h4><i class="icon fa fa-warning"></i> '+$language.errorHeader+'</h4>'
                        +'<p>'+$response.message+'</p></div>');
                    $target.html($errorBox);
                    $errorBox.show('slow');
                }
            });
        });
    },
    get: function($url, $options) {
        $.get($url, $options.data)
        .done(function($response) {
            if(false == $response.status) {
                if($vsSystem.isFunction($options.fail)) {
                    $options.fail($response);
                }
            }
            else {
                if($vsSystem.isFunction($options.success)) {
                    $options.success($response);
                }
                return true;
            }
        })
        .fail(function( $jqXHR, $textStatus ) {
            var $response = { jqXHR: $jqXHR, message: $textStatus };
            $options.fail($response);
        });

        return false;
    },
    /**
     * Ajax calling with post method.
     * @return {boolean}
     */
    post: function($url, $options) {
        $options.method = 'POST';
        // Fix for duplicate post calling when success
        var $success = null;
        if($vsSystem.isDefined($options.success)) {
            $success = $options.success;
            $options.success = null;
        }

        $.ajax($url, $options)
        .done(function($response) {
            if(false == $response.status) {
                if($vsSystem.isFunction($options.fail)) {
                    $options.fail($response);
                }
            }
            else {
                if($vsSystem.isFunction($success)) {
                    $success($response);
                }
                return true;
            }
        })
        .fail(function( $jqXHR, $textStatus ) {
            var $response = { jqXHR: $jqXHR, message: $textStatus };
            $options.fail($response);
        })
        .always(function(){
            if($vsSystem.isFunction($options.always)) {
                $options.always();
            }
        });

        return false;
    },
    /**
     * Reset numbering in list of elements that contain number.
     * @param  {string} $selector - jQuery selector.
     */
    resetNumber: function($selector) {
        var $count = 1;
        $($selector).each(function(){
            $(this).html($count);
            $count++;
        });
    },
    toggleStatus: function($data) {
        $('body').on('click', $data.selector, function(e){
            e.preventDefault();
            $vsAdmin.blockPage();

            var $selector = $(this);
            var $itemId = $(this).data('id');
            var $status = $(this).data('status');
            var $method = $status?'disable':'enable';
            if($vsSystem.isDefined($(this).data('extend'))) var $extendMethod = $(this).data('extend');
            else $extendMethod = '';

            var $url = $moduleURL + $method + '/' + $extendMethod;

            $.get($url,{ item_id: $itemId }).done(function(data) {
                if (data.status == true) {
                    if($status) {
                        $selector.data('status',false);
                        $selector.attr('title', $data.disabledText);
                        $selector.children('i').removeClass('fa-toggle-on');
                        $selector.children('i').addClass('fa-toggle-off');
                    } else {
                        $selector.data('status',true);
                        $selector.attr('title', $data.enabledText);
                        $selector.children('i').removeClass('fa-toggle-off');
                        $selector.children('i').addClass('fa-toggle-on');
                    }

                    notie.alert(1, data.message, 3);
                } else {
                    notie.alert(3, data.message, 3);
                }

                $vsAdmin.unblockPage();
            })
            .fail(function( jqXHR, textStatus ) {
                notie.alert(3, "Request failed: " + textStatus,3 );
                $vsAdmin.unblockPage();
            });
        });
    },
    /**
     * Apply select2 with remote call to select form control.
     * @param  {json} $data - See list of data below.
     */
    selectSearch: function($data) {
        if(!$vsSystem.isDefined($data.container)) {
            console.log('$data.container is not defined');
            return;
        }

        if(!$vsSystem.isDefined($data.url)) {
            console.log('$data.url is not defined');
            return;
        }
        // // Default error loading message
        // if(!$vsSystem.isDefined($data.errorLoading)) {
        //     $data.errorLoading = function() {
        //         return 'The results could not be loaded.';
        //     };
        // }

        if($data.displaySelectedMessage == true) {
            var $selectedMessage = function() {
                return 'The item you have entered has been selected. Please check on the list.'
            };

            if(!$vsSystem.isDefined($data.language)) {
                $data.language = {
                    selectedMessage: function() {
                        return 'The item you have entered has been selected. Please check on the list.'
                    }
                }
            } else if(!$vsSystem.isDefined($data.language.selectedMessage)) {
                $data.language.selectedMessage = function() {
                    return 'The item you have entered has been selected. Please check on the list.'
                };
            }
        }

        // Set default format if format callback is not set
        if(!$vsSystem.isDefined($data.formatCallback)) {
            $data.formatCallback = function(data, container) {
                if($data.displaySelectedMessage == true && data.hasSelected == true) {
                    // var $select2Instance = $data.container.data('select2');console.log('selected');
                    // $select2Instance.trigger('results:message', {
                    //     message: 'selectedMessage'
                    // });
                    container.append($data.selectedMessage);
                    return false;
                }

                var markup = "<div class='select2-result clearfix'>" +
                "<div class='select2-result__meta'>" +
                "<div class='select2-result__title'>" + data.text + "</div></div></div>";

                return markup;
            };
        }

        if(!$vsSystem.isDefined($data.formatSelectionCallback)) {
            $data.formatSelectionCallback = function(data) {
                return data.text;
            };
        }

        if(!$vsSystem.isDefined($data.placeholder)) $data.placeholder = '';
        if(!$vsSystem.isDefined($data.tags)) $data.tags = false;
        if(!$vsSystem.isDefined($data.multiple)) $data.multiple = false;
        if(!$vsSystem.isDefined($data.tokenSeparators)) $data.tokenSeparators = [','];
        if(!$vsSystem.isDefined($data.minimumInputLength)) $data.minimumInputLength = 3;
        if(!$vsSystem.isDefined($data.cache)) $data.cache = true;

        $data.container.select2({
            language: $data.language,
            placeholder: $data.placeholder,
            tags: $data.tags,
            multiple: $data.multiple,
            tokenSeparators: $data.tokenSeparators,
    		createTag: function ($params) {
    		    var $term = $.trim($params.term);
    		    if ($term === '') {
    		      return null;
    		    }

    		    return {
    		      id: $term,
    		      text: $term,
    		      newTag: true // add additional parameters
    		    }
    		},
            /**
             * If tag match with remote result, ignore it.
             * This function to make non case-sensitive suggestion.
             * @param  {array} data - Select2 data.
             * @param  {object} tag  - Tag data.
             */
            insertTag: function(data, tag) {
                var $found = false;
                $.each(data, function(index, value) {
                    if($.trim(tag.text).toUpperCase() == $.trim(value.text).toUpperCase()) {
                        $found = true;
                    }
                });

                if(!$found) data.unshift(tag);
            },
            ajax: {
                async: true,
                url: function() {
                    var $url = $data.url;
                    if($vsSystem.isDefined($data.ignoreIds)) {
                        var $ignoreIds = '';
                        if(typeof $data.ignoreIds == 'function') {
                            $ignoreIds = $data.ignoreIds();
                        } else $ignoreIds = $data.ignoreIds;
                        $url += '&ignore_ids='+$ignoreIds;
                    }

                    return $url;
                },
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        keyword: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    // parse the results into the format expected by Select2
                    // since we are using custom formatting functions we do not need to
                    // alter the remote JSON data, except to indicate that infinite
                    // scrolling can be used
                    params.page = params.page || 1;
                    return {
                        results: data,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: $data.cache,

            },
            escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: $data.minimumInputLength,
            templateResult: $data.formatCallback, // omitted for brevity, see the source of this page
            templateSelection: $data.formatSelectionCallback // omitted for brevity, see the source of this page
        });
        // Fix select2 position after ajax select
        var $select2Instance = $data.container.data('select2');
        $select2Instance.on('results:message', function(params){
            this.dropdown._resizeDropdown();
            this.dropdown._positionDropdown();
        });
    },
    /**
     * Activate a menu with specified path.
     * @param  {string} $path E.g 'admin/all'.
     */
    activateMenu: function($path) {
        $('#sidebar-menu').find('a').filter(function(){
            return $(this).attr('href') == $baseURL+$path;
        }).parents('li').addClass('active');
    },
    autoActivateMenu: function(){
        $('#sidebar-menu .active').parents('li').each(function() {
            $(this).addClass('active');
        });
    }
}

// Initialize
$(document).ready(function() {
    $vsAdmin.initCheck();
    $vsAdmin.initSelect();
    $(document).on('click', function($e) {
        if($($e.target).closest('.vs-select-list').length == 0) {
            $('.vs-select-list ul').hide();
        }
    })

    $('.vs-select-list').click(function($e) {
        if($($e.target).closest('.vs-select-list ul').length > 0) return;

        $(this).find('ul').toggle();
    });
});
