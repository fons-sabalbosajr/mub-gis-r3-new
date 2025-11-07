/*
 * Application  : Emission Inventory System
 * File         : emb.js
 * Develop By   : Avinnovz Technologies
 * Developer    : Louiela Dulguime, Rexie Galban
 * Version      : 1.0
 */

(function () {

    var emb = {

        base_url: '',

        init: function () {

            this.setBaseURL();

            this.userModule();

            this.datePickerApp();

            this.reportModule();

            this.filteringOption();

            $("body").on("submit", "form", function() {
				$(this).submit(function() {
					return false;
				});
				return true;
			});

        },

        setBaseURL: function () {
            this.base_url = jQuery('.site_title').attr('href');
            console.log('base_url: '+this.base_url);
        },

		userModule: function() {
            var nbset = 1;

            $("#selectall").click(function(){
				$('input:checkbox').not(this).prop('checked', this.checked);
				console.log('select all');
            });
            $(".users_info select#user_department").change(function() {
                var value = $(this).val();
                if(value == 2) { //EMED-HAZ-AWECMES
                    $('.assigned_area_container').css('display','none');
                    $('.nb_type').css('display','block');
                    $('.nb_type_btn').css('display','block');
                    $('select#assigned_area').val('');
                } else {
                    $('.assigned_area_container').css('display','block');
                    $('.nb_type').css('display','none');
                    $('.nb_type_btn').css('display','none');
                    $('select#nb_type').val('');
                }
            });
            //.nb_type.nbset'+nbset.toString()+'
            $(document).on("change",'.users_info select#nb_type', function() {
                var nbset = $(this).closest(".form-group.nb_type").data("nb");
                console.log('nbset check: '+nbset);
                var type_id = $(this).val();
                jQuery.ajax({
                    type: "POST",
                    url: emb.base_url+'api/establishment/getnbsubtype',
                    data: {
                            type_id: type_id
                        },
                    success: function(response){
                        //var obj = jQuery.parseJSON(response);
                        var html = '<option disabled value="" selected> Select Nature of Business Sub Type </option>';
                        $.each( response, function( key, item ) {
                            html += '<option value="'+item.id+'">'+item.subtype+'</option>';
                        });
                        $('.nb_type.nbset'+nbset+' select#nb_subtype').html(html);
                        $('select#nb_subtype').css('display','block');
                    },
                    error: function (response){
                        console.log('error');
                    }
                });
            });
            //$(".users_info .nb_type.nbset"+nbset.toString()+" select#nb_subtype").change(function() {
            $(document).on("change",'.users_info select#nb_subtype', function() {
                var nbset = $(this).closest(".form-group.nb_type").data("nb");
                var subtype_id = $(this).val();
                //var nb_number = $(this).closest('.form-group.nb_type').data('nb');
                console.log('nbset: '+nbset);
                jQuery.ajax({
                    type: "POST",
                    url: emb.base_url+'api/establishment/getnbspecsubtype',
                    data: {
                            subtype_id: subtype_id
                        },
                    success: function(response){
                        var html = '<option disabled value="" selected> Select Nature of Business Specific Sub Type </option>';
                        $.each( response, function( key, item ) {
                            html += '<option value="'+item.id+'">'+item.specific_subtype+'</option>';
                        });
                        $('.nb_type.nbset'+nbset+' select#nb_specsubtype').html(html);
                        $('select#nb_specsubtype').css('display','block');
                    },
                    error: function (response){
                        console.log('error');
                    }
                });
            });

            $(".users_info .nb_type_btn .addnb").on('click', function() {
                //var nb_init = $(this).closest('.form-group.nb_type').data('nb');
                nbset = nbset + 1;
                console.log('nbset: '+nbset);
                var html = '';
                html += '<div class="form-group nb_type nbset'+nbset+'" data-nb="'+nbset+'">';
                html += '<label class="control-label col-md-3 col-sm-3 col-xs-12">Nature of Business <span id="nb_count"></span>:</label>';
                html += '<div class="col-md-9 col-sm-9 col-xs-12">';
                html += '<select class="select2_single form-control" tabindex="-1" id="nb_type">';
                html += '<option disabled="" value="" selected=""> Select Nature of Business Type </option>';
                html += '<option value="1">Heavy and other processing/manufacturing Industries</option>';
                html += '<option value="2">Resource Extractive Industries</option>';
                html += '<option value="3">Infrastructure Projects</option>';
                html += '<option value="4">Golf Course and other Tourism Projects</option>';
                html += '<option value="5">Other Projects</option>';
                html += '</select>';
                html += '<select class="select2_single form-control sub_type" id="nb_subtype"></select>';
                html += '<select class="select2_single form-control sub_type" name="nb_specsubtype[]" id="nb_specsubtype"></select>';
                html += '<div class="messages"></div>';
                html += '</div></div>';
                $('#nb_duplicate').append(html);
                if(nbset == 2) {
                    $('.nbset1 #nb_count').html(nbset-1);
                }
                $('.nbset'+nbset+' #nb_count').html(nbset);
            });

            $(document).on('click','#update_btn',function() {
                $("#assigned_inspector_container").hide();
                $("#select_inspector_container").show();
                $("#update_btn").hide();
                $("#cancel_update_btn").removeClass("hidden");
				console.log('Selected select_inspector_container');
            });
            $(document).on('click','#cancel_update_btn',function() {
                $("#assigned_inspector_container").show();
                $("#select_inspector_container").hide();
                $("#update_btn").show();
                $("#cancel_update_btn").addClass("hidden")();
            });
            // $("#select_inspector_container").click(function(){
			// 	$("#assigned_inspector_container").hide();
            //     $("#select_inspector_container").show();
			// 	console.log('Selected select_inspector_container');
            // });
        },

        datePickerApp: function () {
            console.log('test');

            if (typeof ($.fn.daterangepicker) === 'undefined') {
                return;
            }
            console.log('init_daterangepicker');

            $('#single_cal3').daterangepicker({
                singleDatePicker: true,
                singleClasses: "picker_3"
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });

            $('#single_cal4').daterangepicker({
                singleDatePicker: true,
                singleClasses: "picker_4"
            }, function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
            });

            var cb = function (start, end, label) {
                console.log(start.toISOString(), end.toISOString(), label);
                $('#date-picker span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            };

            var optionSet1 = {
                startDate: moment().weekday(0),
                endDate: moment().weekday(6),
                minDate: '01/01/2000',
                maxDate: moment().subtract(-1, 'days'),
                dateLimit: {
                    days: 60
                },
                showDropdowns: true,
                showWeekNumbers: true,
                timePicker: false,
                timePickerIncrement: 1,
                timePicker12Hour: true,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                opens: 'left',
                buttonClasses: ['btn btn-default'],
                applyClass: 'btn-small btn-primary',
                cancelClass: 'btn-small',
                format: 'MM/DD/YYYY',
                separator: ' to ',
                locale: {
                    applyLabel: 'Submit',
                    cancelLabel: 'Clear',
                    fromLabel: 'From',
                    toLabel: 'To',
                    customRangeLabel: 'Custom',
                    daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
                    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                    firstDay: 1
                }
            };

            $('#date-picker span').html(moment().subtract(29, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
            $('#date-picker').daterangepicker(optionSet1, cb);
            $('#date-picker').on('show.daterangepicker', function () {
                console.log("show event fired");
            });
            $('#date-picker').on('hide.daterangepicker', function () {
                console.log("hide event fired");
            });
            $('#date-picker').on('apply.daterangepicker', function (ev, picker) {
                console.log("apply event fired, start/end dates are " + picker.startDate.format('MMMM D, YYYY') + " to " + picker.endDate.format('MMMM D, YYYY'));
            });
            $('#date-picker').on('cancel.daterangepicker', function (ev, picker) {
                console.log("cancel event fired");
            });
            $('#options1').click(function () {
                $('#date-picker').data('daterangepicker').setOptions(optionSet1, cb);
            });
            $('#options2').click(function () {
                $('#date-picker').data('daterangepicker').setOptions(optionSet2, cb);
            });
            $('#destroy').click(function () {
                $('#date-picker').data('daterangepicker').remove();
            });


            //recipientsDateSearchFiltering
            if (typeof (jQuery.fn.daterangepicker) === 'undefined') {
                return;
            }
            console.log('init_daterangepicker_search_filtering');

            jQuery('#date_filter').val('');

            jQuery('#date_filter').daterangepicker({
                autoUpdateInput: false,
                showDropdowns: true,
                minYear: 1910,
                maxYear: parseInt(moment().format('YYYY'), 30)
            }, function (start, end, label) {
                var years = moment().diff(start, 'years');
                jQuery('[name="age"]').val(years);

                jQuery('#date_filter').val(start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
                console.log(start.toISOString(), end.toISOString(), label);
            });
        },

        reportModule: function() {
            $('#pr_submit').on('click', function (e) {
                var date_input = $('input[name=date]').val();
                $('#date_filter').removeClass('error');

                console.log('date: '+date_input);
                $('.loading').html('<img src="'+emb.base_url+'assets/images/loading_big.svg">');
                $('#printableArea .table tbody').html('');
                console.log('true');
                var date_split = date_input.split(' to ');
                var date_from = date_split[0];
                var date_to = date_split[1];

                var province = $('select[name=province]').val();
                var municipality = $('select[name=municipality]').val();
                var status = $('select[name=status]').val();
                var inspector = $('select[name=inspector]').val();

                console.log('province: '+province);
                console.log('municipality: '+municipality);
                console.log('status: '+status);
                console.log('date_from: '+date_from);
                console.log('date_to: '+date_to );
                console.log('inspector: '+inspector);

                jQuery.ajax({
                    type: "POST",
                    url: emb.base_url+'api/establishment/getestablishment',
                    data: {
                            date_from: date_from,
                            date_to: date_to,
                            province: province,
                            municipality: municipality,
                            status: status,
                            inspector: inspector
                        },
                    success: function(response){
                        var obj = jQuery.parseJSON(response);
                        //console.log(response);
                        //window.report_data = response;
                        var html = '';
                        var counter = 1;
                        $.each( obj, function( key, item ) {
                            html += '<tr>';
                            html += '<td>'+counter+'</td>';
                            html += '<td>'+item.name+'</td>';
                            html += '<td>'+item.province+'</td>';
                            html += '<td>'+item.municipality+'</td>';
                            html += '<td>'+item.barangay+'</td>';
                            html += '<td>';
                            if(item.status != null && item.status != "saved") {
                                html += '<span class="label label-'+getLabelColor(item.status)+'">'+item.status+'</span>';
                            } else {
                                html += 'No ICIR';
                            }
                            html += '</td>';
                            if(item.last_inspection != null) {
                                html += '<td>'+item.last_inspection+'</td>';
                            } else {
                                html += '<td>-</td>';
                            }
                            html += '</tr>';
                            counter++;
                        });

                        $('.loading').html('');
                        // $('#printableArea span.courierName').html(courier[0].firstname+' '+courier[0].middlename+' '+courier[0].lastname);
                        $('.total span.label').html(obj.length);
                        $('#printableArea .table tbody').html(html);

                        $('.total').show();
                        $('#printableButton').show();
                        $('#printableArea').show();
                        // $('#downloadCSV').show();
                    },
                    error: function (response){
                        console.log('error');
                    }
                });

            });

            $('#printBtn').on('click', function (e) {
                printDiv('printableArea');
            });

            $('#downloadPDF').on('click', function (e) {
                downloadPDF('');
            });

            $('#downloadCSV').on('click', function (e) {
                // downloadCSV($('#performance_table'), 'courier-recipients.csv');
                downloadCSV.apply(this, [$('#performance_table'), 'establishment_report.csv']);
                // $("#printableArea .table").tableToCSV();
            });

            function printDiv(divName) {
                var printContents = document.getElementById(divName).innerHTML;

                var originalContents = document.body.innerHTML;

                document.body.innerHTML = printContents;

                window.print();

                document.body.innerHTML = originalContents;
           }

           function downloadPDF() {
               console.log('downloadPDF function');
               var columns = ["#","Recipient name", "Barangay", "Courier", "Birthday", "Status", "Remarks", "Timestamp"];
               var rows = [];
               var counter = 1;
               $.each( report_data, function( key, item ) {
                   var courier_name = item.firstname+' '+item.middlename+' '+item.lastname;
                   var sc_birthday = new Date(item.sc_birthday);
                   sc_birthday = (sc_birthday.getMonth() + 1) + '/' + sc_birthday.getDate() + '/' +  sc_birthday.getFullYear();
                   var received_timestamp = '-';
                   var remarks_info = '-';
                   if(typeof(item.gift_log) != "undefined" && item.gift_log !== null) {
                       received_timestamp_json = jQuery.parseJSON('['+item.gift_log+']');
                       $.each(received_timestamp_json.reverse(), function(idx, obj) {
                           // if(obj.remarks == 'received') {
                           // }
                           if(obj.remarks != 'added') {
                               received_timestamp = obj.date;
                               remarks_info = obj.remarks_info;
                               return false;
                           }
                       });
                   }
                   new_rows = [counter, item.sc_full_name, item.barangay_name, courier_name, sc_birthday, item.sc_remarks, remarks_info, received_timestamp];
                   rows.push(new_rows);
                   counter++;
               });

               var doc = new jsPDF('l', 'mm', [297, 210]);
               doc.autoTable(columns, rows);
               doc.save('recipients.pdf');
           }

           function downloadCSV($table, filename) {
               var $rows = $table.find('tr:has(td),tr:has(th)'),
               tmpColDelim = String.fromCharCode(11),
               tmpRowDelim = String.fromCharCode(0),

               colDelim = '","',
               rowDelim = '"\r\n"',

               csv = '"' + $rows.map(function (i, row) {
                   var $row = $(row), $cols = $row.find('td,th');

                   return $cols.map(function (j, col) {
                       var $col = $(col), text = $col.text();

                       return text.replace(/"/g, '""');

                   }).get().join(tmpColDelim);

               }).get().join(tmpRowDelim)
                   .split(tmpRowDelim).join(rowDelim)
                   .split(tmpColDelim).join(colDelim) + '"',

               csvData = 'data:application/csv;charset=utf-8,' + encodeURIComponent(csv);

               if (window.navigator.msSaveBlob) {
                   window.navigator.msSaveOrOpenBlob(new Blob([csv], {type: "text/plain;charset=utf-8;"}), "csvname.csv")
               }
               else {
                   $('#downloadCSV').attr({ 'download': filename, 'href': csvData, 'target': '_blank' });
               }
           }

           function getLabelColor(action){
            var value = 'defualt';
            switch(action){
                case 'pending':
                    value = 'primary';
                    break;
                case 'approved':
                    value = 'success';
                    break;
                case 'denied':
                    value = 'danger';
                    break;
            }
            return value;
           }
        },
        filteringOption: function(){

            // start.dashboard search filtering
            jQuery('.filter_province_').change(function(){

                var province_id = jQuery(this).val();

                var pageID = jQuery('.pageId').attr('id');

                var municipality_default = 'Select Municipality ';

                if (pageID == "establishments-page") {
                    municipality_default = 'Municipality';
                }


                if ( pageID == "mapviews" || pageID == "pdfviews" ) {
                    municipality_default = 'All';
                }

                jQuery.ajax({
                    type: "POST",
                    url: emb.base_url+'dashboard/filter_id',
                    data: {
                            province_id: province_id
                        },
                    success: function(response){
                    var obj = jQuery.parseJSON(response);

                        var html = '<option disabled value="" selected> '+municipality_default+' </option>';
                        $.each( obj, function( key, item ) {
                            html += '<option value="'+item.id+'">'+item.municipality+'</option>';
                        });
                        $('.filter_municipality_').html(html);
                    },
                    error: function (response){
                        console.log('error');
                    }
                });

            });
            // end.dashboard search filtering
        }

    }

    jQuery(document).ready(function () {
        emb.init();
    });

    jQuery(window).load(function () {

    });

})();
