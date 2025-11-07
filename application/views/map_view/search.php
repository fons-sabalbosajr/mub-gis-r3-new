<div class="right_col" role="main" id="{pageId}">
  <div class="row">
    <div class="col-12">
      <div class="x_panel">
        <div class="row x_title">
          <div class="col-md-6">
            <h2>Filter Mark Locations</h2>
          </div>
        </div>

        <div class="row x_content">
          <form action="<?php echo site_url('/map/searching'); ?>" method="post">
            <div class="col-md-2">
              <label for="province">Province:</label>
              <select id="province" class="form-control" name="province">
                <option value="all" selected>All</option>
                <?php foreach ($provinces as $row) { ?>
                  <?php
                    $selected = '';

                    if ($province_filtered == $row->province) {
                      $selected = 'selected';
                    }
                  ?>

                  <option value="<?php echo $row->province; ?>" <?php echo $selected; ?>><?php echo $row->province; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-3">
              <label for="municipality">Municipality:</label>
              <select id="municipality" class="form-control" name="municipality">
                <option value="all" selected>All</option>
                <?php foreach ($municipalities as $row) { ?>
                  <?php
                    $selected = '';

                    if ($municipality_filtered == $row->municipality) {
                      $selected = 'selected';
                    }
                  ?>

                  <option value="<?php echo $row->municipality; ?>" <?php echo $selected; ?>><?php echo $row->municipality; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-3">
              <label for="district">District:</label>
              <select id="district" class="form-control" name="district">
                <option value="all" selected>All</option>
                <?php foreach ($districts as $row) { ?>
                  <?php

                    $selected = '';

                    if ($district_filtered == $row->district) {
                      $selected = 'selected';
                    }
                  ?>

                  <option value="<?php echo $row->district; ?>" <?php echo $selected; ?>><?php echo $row->district; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-3">
              <label for="law">Applicable Law:</label>
              <select id="law" class="form-control" name="law">
                <option value="all" selected>All</option>
                <option value="1" <?php if ($law_filtered == '1') { echo 'selected'; } ?>>PD 1586</option>
                <option value="2" <?php if ($law_filtered == '2') { echo 'selected'; } ?>>RA 6969</option>
                <option value="3" <?php if ($law_filtered == '3') { echo 'selected'; } ?>>RA 8749</option>
                <option value="4" <?php if ($law_filtered == '4') { echo 'selected'; } ?>>RA 9275</option>
                <option value="5" <?php if ($law_filtered == '5') { echo 'selected'; } ?>>RA 9003</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="nature">Nature of Business:</label>
              <select id="nature" class="form-control" name="nature">
                <option value="all" selected>All</option>
                <?php foreach ($natures as $row) { ?>
                  <?php
                    $selected = '';

                    if ($nature_filtered == $row->id) {
                      $selected = 'selected';
                    }
                  ?>

                  <option value="<?php echo $row->id; ?>" <?php echo $selected; ?>><?php echo $row->specific_subtype; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-3">
              <label for="date">Date:</label>
              <input type="date" id="date" class="form-control" name="date" value="<?php echo $date_filtered; ?>">
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <button type="submit" class="btn btn-info btn-block" style="display: block;">Filter</button>
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <button type="reset" class="btn btn-block" style="display: block;">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="x_panel">
        <div class="row x_title">
          <div class="col-md-6">
            <h2>{title}</h2>
          </div>
        </div>

        <div class="row x_content">
          <div class="col-md-12" id="map"></div>
          <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjijrLjoX0WJkpSW3Dpfqw2UqbnkpvwTE&callback=initMap&v=weekly" async></script>
          <script>
            var map;
            var markers = [];
            var locations = [
              <?php foreach ($locations as $row) {
                if ($row->date_inspection == '') {
                  $converted_date = 'No Data Saved';
                }

                else {
                  $converted_date = date('F d, Y', strtotime($row->date_inspection));
                }

                $applicable_laws_container = array();

                if ($row->app_law_PD_1586 == '1') {
                  array_push($applicable_laws_container, 'PD 1586');
                }

                if ($row->app_law_RA_6969 == '1') {
                  array_push($applicable_laws_container, 'RA 6969');
                }

                if ($row->app_law_RA_8749 == '1') {
                  array_push($applicable_laws_container, 'RA 8749');
                }

                if ($row->app_law_RA_9275 == '1') {
                  array_push($applicable_laws_container, 'RA 9275');
                }

                if ($row->app_law_RA_9003 == '1') {
                  array_push($applicable_laws_container, 'RA 9003');
                }

                $applicable_laws_count = count($applicable_laws_container);
                $applicable_laws_content = "";

                for ($i = 0; $i < $applicable_laws_count; $i++) {
                  if ($i < $applicable_laws_count - 2) {
                    $applicable_laws_content .= $applicable_laws_container[$i] . ', ';
                  }

                  else if ($i < $applicable_laws_count - 1) {
                    $applicable_laws_content .= $applicable_laws_container[$i] . ' and ';
                  }

                  else {
                    $applicable_laws_content .= $applicable_laws_container[$i];
                  }
                }

                echo
                  '["' .
                  $row->province . '", "' . $row->municipality . '", "' . $row->barangay . '", "' . $row->district . '", ' .
                  $row->latitude . ', ' . $row->longitude . ', "' .
                  $row->name . '", "' . $row->specific_subtype . '", "' . $row->type . '", "' . $row->subtype . '", "' .
                  $applicable_laws_content . '", "' . $converted_date . '"],';
              } ?>
            ];
            var url = "<?php echo base_url(); ?>";

            function initMap() {
              map = new google.maps.Map(document.getElementById('map'), {
                zoom: 8,
                center: new google.maps.LatLng(15.41231, 120.76221),
              });

              for (var i = 0; i < locations.length; i++) {
                addMarker(locations[i]);
              }

              function addMarker(properties) {
                var title = properties[5];
                var content =
                  '<strong>' + properties[6] + '</strong>' + '<br><br>' +
                  '<strong>Address: </strong>' + properties[2] + ', ' + properties[1] + ', ' + properties[0] + '<br>' +
                  '<strong>District: </strong>' + properties[3] + '<br><br>' +
                  '<strong>Nature of Business: </strong>' + '<br>' +
                  properties[8] + '<br>' +
                  properties[9] + '<br>' +
                  properties[7] + '<br><br>' +
                  '<strong>Applicable Law/s: </strong>' + '<br>' +
                  properties[10] + '<br><br>' +
                  '<strong>Date of Inspection: </strong>' + properties[11] + '<br>';
                var position = new google.maps.LatLng(properties[4], properties[5]);
                var province = properties[0];
                var infoWindow = new google.maps.InfoWindow({
                  content: ''
                });

                switch (province) {
                  case "Aurora":
                    marker_color = url + "assets/mapview/pin-red-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Bataan":
                    marker_color = url + "assets/mapview/pin-yellow-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Bulacan":
                    marker_color = url + "assets/mapview/pin-green-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Nueva Ecija":
                    marker_color = url + "assets/mapview/pin-light-blue-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Pampanga":
                    marker_color = url + "assets/mapview/pin-blue-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Tarlac":
                    marker_color = url + "assets/mapview/pin-dark-blue-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  case "Zambales":
                    marker_color = url + "assets/mapview/pin-purple-icon.png";

                    icon = {
                      url: marker_color,
                      scaledSize: new google.maps.Size(30, 30)
                    }
                    break;

                  default:
                    break;
            		}

                var marker = new google.maps.Marker({
                  map: map,
                  title: title,
                  icon: icon,
                  position: position,
                  category: title,
                  infowindow: infoWindow
                });
                markers.push(marker);

                if (properties.icon) {
                  marker.setIcon(properties.icon);
                }

                google.maps.event.addListener(marker, 'click', (function(marker, content) {
                  return function() {
                    infoWindow.setContent(content);
                    infoWindow.open(map, marker);
                    map.panTo(this.getPosition());
                    map.setZoom(9);
                    closeAllInfoWindows(map);
                    this.infowindow.open(map, this);
                  }
                })(marker, content));
              }

              filterLocations = function(category) {
                for (var i = 0; i < locations.length; i++) {
                  properties = markers[i];

                  if (properties.category == category || category.length === 0) {
                    properties.setVisible(true);
                    closeAllInfoWindows(map);
                  } else {
                    properties.setVisible(false);
                  }
                }
              }

              function closeAllInfoWindows(map) {
                markers.forEach(function(marker) {
                  marker.infowindow.close(map, marker);
                });
              }
            }
          </script>
				</div>

        <div>
          <h4>Status Legend</h4>
          <div><i class="fa fa-square" style="color: #FF0000;"></i> Aurora</div>
          <div><i class="fa fa-square" style="color: #FFFF00;"></i> Bataan</div>
          <div><i class="fa fa-square" style="color: #00FF00;"></i> Bulacan</div>
          <div><i class="fa fa-square" style="color: #00FFFF;"></i> Nueva Ecija</div>
          <div><i class="fa fa-square" style="color: #4A86E8;"></i> Pampanga</div>
          <div><i class="fa fa-square" style="color: #0000FF;"></i> Tarlac</div>
          <div><i class="fa fa-square" style="color: #9900FF;"></i> Zambales</div>
        </div>
      </div>
    </div>
  </div>
</div>
