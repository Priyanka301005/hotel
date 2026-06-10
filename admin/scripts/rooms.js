let add_room_form = document.getElementById('add_room_form');

add_room_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_room();
});

function add_room() {
  let data = new FormData();
  data.append('add_room', '');

  ['name', 'area', 'price', 'quantity', 'adult', 'children', 'desc'].forEach(field => {
      data.append(field, add_room_form.elements[field].value);
  });

  let features = Array.from(document.querySelectorAll("input[name='features[]']:checked")).map(el => parseInt(el.value));
  let facilities = Array.from(document.querySelectorAll("input[name='facilities[]']:checked")).map(el => parseInt(el.value));

  data.append('features', JSON.stringify(features));
  data.append('facilities', JSON.stringify(facilities));

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/rooms.php", true);

  xhr.onload = function () {
      let res = this.responseText.trim();
      console.log("Server Response:", res);

      let modalElement = document.getElementById('add-room');
      let modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);

      document.activeElement.blur();  
      modal.hide();

      if (res == "1") {
          alert('success', 'New room added!');
          add_room_form.reset();
          get_all_rooms();
      } else {
          alert('error', 'Server error: ' + res);
      }
  };

  xhr.onerror = function () {
      alert("Request failed. Check your connection or server.");
  };

  xhr.send(data);
}


function get_all_rooms() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        document.getElementById('room-data').innerHTML = this.responseText;
    };

    xhr.send('get_all_rooms=1');
}


window.onload = function() {
    get_all_rooms();
};



//this section is used to data fetch
function edit_details(id) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        const data = JSON.parse(this.responseText);
        const form = document.getElementById('edit_room_form');

        // Always reset the form
        form.reset();

        // Set main fields
        form.elements['room_id'].value = data.roomdata.id;
        form.elements['name'].value = data.roomdata.name;
        form.elements['area'].value = data.roomdata.area;
        form.elements['price'].value = data.roomdata.price;
        form.elements['quantity'].value = data.roomdata.quantity;
        form.elements['adult'].value = data.roomdata.adult;
        form.elements['children'].value = data.roomdata.children;
        form.elements['desc'].value = data.roomdata.description;

        // Uncheck all checkboxes first
        form.querySelectorAll("input[name='features[]']").forEach(el => el.checked = false);
        form.querySelectorAll("input[name='facilities[]']").forEach(el => el.checked = false);

        // Check only those returned from server
        data.features.forEach(fid => {
            const el = form.querySelector(`input[name='features[]'][value="${fid}"]`);
            if (el) el.checked = true;
        });
        data.facilities.forEach(fid => {
            const el = form.querySelector(`input[name='facilities[]'][value="${fid}"]`);
            if (el) el.checked = true;
        });
    };

    xhr.send('get_room=' + id);
}




document.getElementById('edit_room_form').addEventListener('submit', function (e) {
    e.preventDefault();
    submit_edit_room();
});



function submit_edit_room() {
  const form = document.getElementById('edit_room_form');
  const data = new FormData();

  // Append form fields
  ['name', 'area', 'price', 'quantity', 'adult', 'children', 'desc', 'room_id'].forEach(field => {
    data.append(field, form.elements[field].value);
  });

  // Checked features and facilities
  const features = Array.from(form.querySelectorAll("input[name='features[]']:checked")).map(el => el.value);
  const facilities = Array.from(form.querySelectorAll("input[name='facilities[]']:checked")).map(el => el.value);

  data.append('features', JSON.stringify(features));
  data.append('facilities', JSON.stringify(facilities));
  data.append('edit_room', 'yes');

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/rooms.php", true);

  const modalElement = document.getElementById('edit-room');
  document.activeElement.blur(); // Remove focus
  const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
  modal.hide();

    if (this.responseText == 1) {
        alert('success', 'Room updated successfully!');
        form.reset();
        get_all_rooms();
     } else {
      alert('error', 'Server down');
    }
 

  xhr.onerror = function () {
    alert('error', 'Connection failed!');
  };

  xhr.send(data);   
}


function toggle_status(id, val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        let res = this.responseText.trim();
        if (res == "1") {
            alert('success','Status toggled!');
            get_all_rooms();
        } else {
            alert('error','Server error: ' + res);
        }
    };

    xhr.send('toggle_status=' + id + '&val=' + val);
}

let add_image_form = document.getElementById('add_image_form');

add_image_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_image();
});

function add_image() {
    let data = new FormData();
    data.append('image', add_image_form.elements['image'].files[0]);
    data.append('room_id', add_image_form.elements['room_id'].value);
    data.append('add_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);

    xhr.onload = function () {
               switch (this.responseText.trim()) {
            case 'no_img':
                alert('error', 'No image was uploaded!', 'image-alert');
                break;
            case 'inv_img':
                alert('error', 'Only JPG, PNG, and WEBP formats are allowed!', 'image-alert');
                break;
            case 'inv_size':
                alert('error', 'Image size must be less than 2MB!', 'image-alert');
                break;
            case 'upd_failed':
                alert('error', 'Image upload failed!','image-alert');
                break;
            default:
                alert('success', 'New Image added!','image-alert');
                room_images(add_image_form.elements['room_id'].value, document.querySelector("#room-images .modal-title").innerText);
                add_image_form.reset(); 
                
               
                break;
        }
    };

    xhr.onerror = function () {
        console.error('Request failed.');
    };

    xhr.send(data);
}

function room_images(id, rname) {
    document.querySelector("#room-images .modal-title").innerText = rname;
    add_image_form.elements['room_id'].value = id;
    add_image_form.elements['image'].value = ''; 

     let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        document.getElementById('room-images-data').innerHTML = this.responseText;
    };

    xhr.send('get_room_images=' + id);
}

function rem_image(img_id, room_id) {
   let data = new FormData();
   data.append('image_id', img_id);
   data.append('room_id', room_id);
    data.append('rem_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (this.responseText.trim() == "1") {
            alert('success', 'Image removed successfully!', 'image-alert');
            room_images(room_id, document.querySelector("#room-images .modal-title").innerText);
        } else {
            alert('error', 'image removal failed!','image-alert');
        }
    };

    xhr.send('rem_image=' + img_id + '&room_id=' + room_id);
}

function thumb_image(img_id, room_id) {
    let data = new FormData();
    data.append('image_id', img_id);
    data.append('room_id', room_id);
    data.append('thumb_image', ''); // This acts as a flag

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);

    xhr.onload = function () {
        if (this.responseText.trim() == "1") {
            alert('success', 'Image Thumbnail changed!', 'image-alert');
            room_images(room_id, document.querySelector("#room-images .modal-title").innerText);
        } else {
            alert('error', 'Thumbnail update failed!', 'image-alert');
        }
    };

    xhr.send(data);
}

function remove_room(room_id) {

    if (confirm("Are you sure you want to remove this room?")) {
        let data = new FormData();
       
        data.append('room_id', room_id);
        data.append('remove_room', '');
        
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms.php", true);

    xhr.onload = function () {
        if (this.responseText.trim() == "1") {
            alert('success', 'Room removed!');
            get_all_rooms();
        } else {
            alert('error', 'Room removal failed!');
        }
    };

    xhr.send(data);
    }
}
