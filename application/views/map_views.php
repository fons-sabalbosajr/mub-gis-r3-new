<div class="right_col" role="main" id="{pageId}">
  <div class="row">

    <div class="col-md-12 col-sm-12 col-xs-12">

      <div class="x_panel" id="basic-info">
        <div class="x_title">
          <h2>{title}</h2>
          <div class="clearfix"></div>
        </div>

        <div class="x_content map-views">
          <div class="col-md-12 col-sm-12 col-xs-12" id="map-fliters">
            <form id="map-views-form" action="<?php echo site_url('/mapviews/searching/'); ?>" method="post">
              <div class="form-group col-md-3" id="province">
                <select id="province" class="form-control" name="province">
                  <option value="">Select Province</option>
                  <?php foreach ($provinces as $row) {
                    echo '<option value="' . $row->province . '">' . $row->province . '</option>';
                  } ?>
                </select>
              </div>

              <div class="form-group col-md-3" id="municipality">
                <select id="municipality" class="form-control" name="municipality">
                  <option value="">Select Municipality</option>
                  <?php foreach ($municipalities as $row) {
                    echo '<option value="' . $row->municipaltity . '">' . $row->municipaltity . '</option>';
                  } ?>
                </select>
              </div>

              <div class="form-group col-md-3" id="barangay">
                <select id="barangay" class="form-control" name="barangay">
                  <option value="">Select Barangay</option>
                  <?php foreach ($barangays as $row) {
                    echo '<option value="' . $row->barangay . '">' . $row->barangay . '</option>';
                  } ?>
                </select>
              </div>

              <div class="col-md-2">
                <button type="submit" id="map_views_submit" class="btn btn-info">View</button>
              </div>
            </form>
          </div>

          <div class="clear"></div>
          <div class="ln_solid"></div>

  				<!-- MAP -->
          <div id="style-selector-control" class="map-control" style="background: #fffcfccc;color: black;padding: 3px 8px;">
            <label style="color:#2b2b2b;margin-right:4px;">MARKERS: </label>

            <input type="radio" name="show-hide" id="hide-poi" class="selector-control">
            <label for="hide-poi">Hide</label>

            <input type="radio" name="show-hide" id="show-poi" class="selector-control" checked="checked">
            <label for="show-poi">Show</label>
          </div>

          <div class="col-md-12 col-sm-12 col-xs-12" id="map"></div>
          <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjijrLjoX0WJkpSW3Dpfqw2UqbnkpvwTE&callback=initMap&v=weekly" async></script>
          <script>
            var map;
            var markers = [];
            var locations = [
              <?php foreach ($locations as $row) {
                echo '["' . $row->province . '", "' . $row->municipaltity . '", "' . $row->barangay . '", ' . $row->latitude . ', ' . $row->longitude . '],';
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
                var title = properties[0];
                var content = properties[0] + '<br>' + properties[1] + '<br>' + properties[2];
                var position = new google.maps.LatLng(properties[3], properties[4]);
                var province = properties[0];
                var infoWindow = new google.maps.InfoWindow({
                  content: ''
                });
                switch (province) {
                  case "Aurora":
                    marker_color = url + "assets/map/icons/green-dot.png";
                    break;

                  case "Bataan":
                    marker_color = url + "assets/map/icons/red-dot.png";
                    break;

                  case "Bulacan":
                    marker_color = url + "assets/map/icons/blue-dot.png";
                    break;

                  default:
                    break;
            		}
                var marker = new google.maps.Marker({
                  map: map,
                  title: title,
                  icon: marker_color,
                  position: position,
                  category: status,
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

          <div class="map-legend">
            <h4>Status Legend</h4>
            <div><i class="fa fa-square" style="color: #4cb344;"></i> Aurora</div>
            <div><i class="fa fa-square red"></i> Bataan</div>
            <div><i class="fa fa-square blue"></i> Bulacan</div>
          </div>
        </div>
      </div>
    <div class="col-sm-5"></div>
  </div>

  <div id="map" class="mt-3" style="width: 100%; height: 500px; margin-top: 25px;"></div>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjijrLjoX0WJkpSW3Dpfqw2UqbnkpvwTE&callback=initMap&v=weekly" async></script>
  <script>
    function initMap() {
      var markers = [];
      var image = {
        url: 'https://www.freeiconspng.com/thumbs/checkmark-png/black-checkmark-png-4.png',
        scaledSize: new google.maps.Size(25, 25)
      };
      var locations = [
        ['0', 'Baler', image, 15.7590, 121.5630, 'Aurora'],
        ['1', 'Casiguran', image, 16.2771, 122.1231, 'Aurora'],
        ['2', 'Abucay', image, 14.7128, 120.4934, 'Bataan'],
        ['3', 'Bagac', image, 14.5892, 120.4127, 'Bataan'],
        ['4', 'Angat', image, 14.9280, 121.0282, 'Bulacan'],
        ['5', 'Balagtas', image, 14.8178, 120.9079, 'Bulacan'],
        ['6', 'Bongabon', image, 15.6274, 121.1452, 'NuevaEcija'],
        ['7', 'Cabanatuan', image, 15.4708, 120.9520, 'NuevaEcija'],
        ['8', 'Angeles', image, 15.1653, 120.6084, 'Pampanga'],
        ['9', 'Bacolor', image, 14.9966, 120.6517, 'Pampanga'],
        ['10', 'Anao', image, 15.7301, 120.6265, 'Tarlac'],
        ['11', 'Capaz', image, 15.3311, 120.5898, 'Tarlac'],
        ['12', 'Botolan', image, 15.2886, 120.0233, 'Zambales'],
        ['13', 'Candelaria', image, 15.6263, 119.9313, 'Zambales'],
        ['14', 'Iba', image, 15.3277, 119.9763, 'Zambales']
      ];

      var map = new google.maps.Map(document.getElementById("map"), {
        center: {
          lat: 14.5995,
          lng: 120.9842
        },
        zoom: 11,
      });

      for (var i = 0; i < locations.length; i++) {
        addMarker(locations[i]);
      }

      function addMarker(properties) {
        var title = properties[1];
        var content = properties[1];
        var icon = properties[2];
        var position = new google.maps.LatLng(properties[3], properties[4]);
        var category = properties[5];
        var infoWindow = new google.maps.InfoWindow({
          content: ''
        });

        var marker = new google.maps.Marker({
          map: map,
          title: title,
          icon: icon,
          position: position,
          category: category,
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
            map.setZoom(11);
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
