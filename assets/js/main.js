// for Establishment Delete Modal
$('#deleteEstablishment').on('show.bs.modal', function(e) {
    var establishment_name =  $(e.relatedTarget).data('name'); //$(this).data('name');
    var establishment_id = $(e.relatedTarget).data('id'); //$(this).data('id');
    var url = $(e.relatedTarget).data('url'); //$(this).data('url');
    var delete_url = url+'del/'+establishment_id

    $(this).find('.btn-submit').attr('href', delete_url);
    $('.est-name').text(establishment_name);
});




$('.btn-conference-info-add').on('click', function() {
  $(".panel-conference-info").removeClass('hidden');
  $(".divider-conference-info-add").addClass('hidden');
  $(".btn-conference-info-add").addClass('hidden');
});

$('.btn-additional-link-add').on('click', function() {
  var FieldTemplate = '<div class="form-group"><label class="col-form-label col-md-3 col-sm-3"></label><div class="col-md-8 col-sm-8 col-xs-12"><input type="text" class="form-control" name="additional_links[]" value=""></div><div class="col-md-1 col-sm-1 col-xs-12"><a class="btn-additional-link-remove">Remove</a></div></div>';

  $(".additional-links-wrapper").append(FieldTemplate);
});

$(".additional-links-wrapper").on('click', '.btn-additional-link-remove', function() {
  $(this).parent('div').parent('div').remove();
});

// $('.btn-additional-link-remove').on('click', function() {
//   $(this).parent('div').remove();
// }





// for City/Province Select Options
// window.onload = function() {
//     this.base_url = jQuery('.site_title').attr('href');
//     // console.log('base_url: '+this.base_url);

// 	var $ = new City();
// 	$.showProvinces("#all_province");
// 	$.showCities("#all_municipality");
// 	$.showProvinces("#establishment_address_province");
// 	$.showCities("#establishment_address_municipality");
// 	$.showProvinces("#filter_province");
// 	$.showCities("#filter_municipality");
// 	// console.log($.getProvinces());
// 	// console.log($.getAllCities());
// 	// console.log($.getCities("Cavite"));
//     // for(let city in $.getCities("Cavite")) {
//     //     console.log($.getCities("Cavite")[city]);
//     // }
// }

// for Search Filtering
$("#search-filtering").keyup(function() {

    // Retrieve the input field text and reset the count to zero
    var filter = $(this).val(),
    count = 0;

    // Loop through the comment list
    $('#establishments-list tr').each(function() {

        // If the list item does not contain the text phrase fade it out
        if ($(this).text().search(new RegExp(filter, "i")) < 0) {
            $(this).hide();

            // Show the list item if the phrase matches and increase the count by 1
        } else {
            $(this).show();
            count++;
        }
    });

});

// for Filter
function filter(id) {
    var province_id = id;
    console.log(province_id);

    $.ajax({
        type: 'POST',
        url: baseURL+'establishments/filter/',
        data: {
            'province_id': province_id
        },

        success: function (data) {
            alert(data);
        }
    });
}

// For Search and Filter
$('#submit_filter').on('click', function (e) {
    var date_input = $('input[name=date]').val();
    $('#date_filter').removeClass('error');

    console.log('date: '+date_input);
    $('.loading').html('<img src="'+base_url+'assets/images/loading_big.svg">');
    console.log('true');
    var date_split = date_input.split(' to ');
    var date_from = date_split[0];
    var date_to = date_split[1];

    var province = $('select[name=province]').val();
    var municipality = $('select[name=municipality]').val();
    var status = $('select[name=status]').val();

    console.log('province: '+province);
    console.log('municipality: '+municipality);
    console.log('status: '+status);
    console.log('date_from: '+date_from);
    console.log('date_to: '+date_to );

    jQuery.ajax({
        type: "POST",
        url: base_url+'establishments/filtered',
        data: {
                date_from: date_from,
                date_to: date_to,
                province: province,
                municipality: municipality,
                status: status
            },
        success: function(response){
            var obj = jQuery.parseJSON(response);
            window.report_data = response;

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
                if(item.status != null) {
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

        },
        error: function (response){
            console.log('error');
        }
    });
});


var cities = {
	'Aurora': [
		'Baler', 'Casiguran', 'Dilasag', 'Dinalungan', 'Dingalan', 'Dipaculao',
		'Maria Aurora', 'San Luis'
	],
	'Bataan': [
		'Abucay', 'Bagac', 'Balanga', 'Dinalupihan', 'Hermosa', 'Limay',
		'Mariveles', 'Morong', 'Orani', 'Orion', 'Pilar', 'Samal',
	],
	'Bulacan': [
		'Angat', 'Balagtas', 'Baliuag', 'Bocaue', 'Bulakan', 'Bustos',
		'Calumpit', 'Doña Remedios Trinidad', 'Guiguinto', 'Hagonoy', 'Malolos', 'Marilao',
		'Meycauayan', 'Norzagaray', 'Obando', 'Pandi', 'Paombong', 'Plaridel',
		'Pulilan', 'San Ildefonso', 'San Jose del Monte', 'San Miguel', 'San Rafael', 'Santa Maria'
	],
	'Nueva Ecija': [
		'Aliaga', 'Bongabon', 'Cabanatuan', 'Cabiao', 'Carranglan', 'Cuyapo',
		'Gabaldon', 'Gapan', 'General Mamerto Natividad', 'General Tinio', 'Guimba', 'Jaen',
		'Laur', 'Licab', 'Llanera', 'Lupao', 'Muñoz', 'Nampicuan',
		'Palayan', 'Pantabangan', 'Peñaranda', 'Quezon', 'Rizal', 'San Antonio',
		'San Isidro', 'Cabaritan', 'San Leonardo', 'Santa Rosa', 'Santo Domingo', 'Talavera',
		'Talugtug', 'Zaragoza'
	],
	'Pampanga': [
		'Angeles', 'Apalit', 'Arayat', 'Bacolor', 'Candaba', 'Floridablanca',
		'Guagua', 'Lubao', 'Mabalacat', 'Macabebe', 'Magalang', 'Masantol',
		'Mexico', 'Minalin', 'Porac', 'San Fernando', 'San Luis', 'San Simon',
		'Santa Ana', 'Santa Rita', 'Santo Tomas', 'Sasmuan'
	],
	'Tarlac': [
		'Anao', 'Bamban', 'Camiling', 'Capas', 'Concepcion', 'Gerona',
		'La Paz', 'Mayantoc', 'Moncada', 'Paniqui', 'Pura', 'Ramos',
		'San Clemente', 'San Jose', 'San Manuel', 'Santa Ignacia', 'Tarlac City', 'Victoria'
	],
	'Zambales': [
		'Botolan', 'Cabangan', 'Candelaria', 'Iba', 'Masinloc', 'Olongapo',
		'Palauig', 'San Antonio', 'San Felipe', 'San Marcelino', 'San Narciso',
		'Santa Cruz', 'Subic'
	],
}

var City = function () {
	this.p = [], this.c = [], this.a = [], this.e = {};
	window.onerror = function () {
		return true;
	}

	this.getProvinces = function () {
		for (let province in cities) {
			this.p.push(province);
		}
		return this.p;
	}
	this.getCities = function (province) {
		if (province.length == 0) {
			console.error('Please input province name');
			return;
		}
		for (let i = 0; i <= cities[province].length - 1; i++) {
			this.c.push(cities[province][i]);
		}
		return this.c;
	}
	this.getAllCities = function () {
		for (let i in cities) {
			for (let j = 0; j <= cities[i].length - 1; j++) {
				this.a.push(cities[i][j]);
			}
		}
		this.a.sort();
		return this.a;
	}
	this.showProvinces = function (element) {
		var str = '<option selected disabled>Select Province</option>';
		for (let i in this.getProvinces()) {
			str += '<option>' + this.p[i] + '</option>';
		}
		this.p = [];
		document.querySelector(element).innerHTML = '';
		document.querySelector(element).innerHTML = str;
		this.e = element;
		return this;
	}
	this.showCities = function (province, element) {
		var str = '<option selected disabled>Select City / Municipality</option>';
		var elem = '';
		if ((province.indexOf(".") !== -1 || province.indexOf("#") !== -1)) {
			elem = province;
		} else {
			for (let i in this.getCities(province)) {
				str += '<option>' + this.c[i] + '</option>';
			}
			elem = element;
		}
		this.c = [];
		document.querySelector(elem).innerHTML = '';
		document.querySelector(elem).innerHTML = str;
		document.querySelector(this.e).onchange = function () {
			var Obj = new City();
			Obj.showCities(this.value, elem);
		}
		return this;
	}
}
