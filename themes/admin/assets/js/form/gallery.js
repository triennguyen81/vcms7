jQuery(function ($) {
    $('#slug').slugify('#title');
    //AutoFill
    $('#title').keyup(function(e) {
        var txtVal = $(this).val();
        $('#heading').val(txtVal);
        $('#gallery').bootstrapValidator('revalidateField', 'slug').bootstrapValidator('revalidateField', 'heading');
    });
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#gallery input:submit").click();
        });
    });
    var changePosition = function(type, entityName, id, positionId){
        var deferred = $.Deferred();
        $.ajax({
            'url': baseURL + '/admin/sort',
            'type': 'POST',
            'data': {
                'type': type,
                'entityName': entityName,
                'id': id,
                'positionEntityId': positionId
            },
            'success': function(data) {
                if (data.success) {
                    console.log('Saved!');
                } else {
                    console.error(data.errors);
                }
            },
            'error': function(){
                console.error('Something wrong!');
            },
            'complete': function(){
                deferred.resolve(true);
            }
        });

        return deferred.promise();
    };
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        var $sortableTable = $('.sortable');
        $('.sortable').droppable().droppable('destroy').droppable({});
        if ($sortableTable.length > 0) {
            $sortableTable.sortable({
                handle: '.sortable-handle',
                axis: 'y',
                update: function(a, b){

                    var entityName = $(this).data('entityname');
                    var $sorted = b.item;

                    var $previous = $sorted.prev();
                    var $next = $sorted.next();

                    var promise;

                    if ($previous.length > 0) {
                        promise = changePosition('moveAfter', entityName, $sorted.data('itemid'), $previous.data('itemid'));
                        $.when(promise).done(function(){
                            // do smth
                        });
                    } else if ($next.length > 0) {
                        promise = changePosition('moveBefore', entityName, $sorted.data('itemid'), $next.data('itemid'));
                        $.when(promise).done(function(){
                            // do smth
                        });
                    } else {
                        console.error('Something wrong!');
                    }
                },
                cursor: "move"
            });
        }
        $('.sortable td').each(function(){ // fix jquery ui sortable table row width issue
            $(this).css('width', $(this).width() +'px');
        });
        $("#page_id").select2();
        $('#gallery').bootstrapValidator({
            excluded: ':disabled',
            feedbackIcons: {
                valid: 'ion-checkmark',
                invalid: 'ion-close',
                validating: 'ion-loop'
            },
            fields: {
                title: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                slug: {
                    validators: {
                        notEmpty: {
                        },
                        remote: {
                            url: url + '/checkSlug/' + id
                        }
                    }
                },
                heading: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                page_id: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
            }
        });
    });
});