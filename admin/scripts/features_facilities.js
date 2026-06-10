
    let feature_s_form = document.getElementById('feature_s_form');
    let facility_s_form = document.getElementById('facility_s_form');

feature_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_feature();
});

function add_feature() {
    let data = new FormData();
    data.append('name', feature_s_form.elements['feature_name'].value); 
    data.append('add_feature', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);

    xhr.onload = function () {
        var modalElement = document.getElementById('feature-s');
        var modal = bootstrap.Modal.getInstance(modalElement);
        modal.hide();

        if (this.responseText.trim() === "1") 
        {
            alert('success', 'New feature added!');
            feature_s_form.elements['feature_name'].value = '';
            get_features();
        }
       else 
       {
          alert('error', 'Server Down!');
       }

    }

    xhr.send(data);
}


function get_features() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('features-data').innerHTML = this.responseText;
    };

    xhr.send('get_features=1');
}

function rem_feature(val)
{
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
         if(this.responseText == 1)
         {
            alert('success','Feature removed !');
            get_features();
         }
         else if(this.responseText == 'room_added'){
            alert('error','Feature is added in romm !');
         }
         else
         {
            alert('error','Server down !');
         }
    };

    xhr.send('rem_feature='+val);
}

facility_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_facility();
});

function add_facility() {
    let data = new FormData();
    data.append('name', facility_s_form.elements['facility_name'].value); 
    data.append('icon', facility_s_form.elements['facility_icon'].files[0]); 
     data.append('desc', facility_s_form.elements['facility_desc'].value); 
    data.append(' add_facility', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);

    xhr.onload = function () {
        var modalElement = document.getElementById('facility-s');
        var modal = bootstrap.Modal.getInstance(modalElement);
        modal.hide();
            
         switch (this.responseText.trim()) {
            case 'inv_img':
                alert('error', 'Only svg are allowed!');
                break;
            case 'inv_size':
                alert('error', 'Image size must be less than 1MB!');
                break;
            case 'upd_failed':
                alert('error', 'Image upload failed!');
                break;
            default:
                alert('success', 'New facility added!');
                facility_s_form.reset();
                get_facilities();
                break;
        }

    }

    xhr.send(data);
}

function get_facilities() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('facilities-data').innerHTML = this.responseText;
    };

    xhr.send('get_facilities=1');
}

function rem_facility(val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/feature_facilities.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        let res = this.responseText.trim();

        if (res == "1") {
            alert('success', 'Facility removed!');
            get_facilities(); // or get_features() if that's the actual refresh function
        }
        else if (res == "room_added") {
            alert('error', 'Facility is assigned to a room!');
        }
        else {
            alert('error', 'Server error!');
        }
    };

    xhr.send('rem_facility=' + val);
}


  window.onload = function() {
    get_features(); 
    get_facilities();}





 