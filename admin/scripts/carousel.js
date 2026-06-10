

  let carousel_s_form  = document.getElementById('carousel_s_form');
  let carousel_picture_inp = document.getElementById('carousel_picture_inp');

 
carousel_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_image();});
    

 function add_image() {
    if (carousel_picture_inp.files.length === 0) {
        alert('error', 'Please select an image to upload!');
        return;
    }

    let data = new FormData();
    data.append('picture', carousel_picture_inp.files[0]);
    data.append('add_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_curd.php", true);

    xhr.onload = function () {
        var modalElement = document.getElementById('carousel-s'); // Fixed ID
        if (modalElement) {
            var modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) modal.hide();
        }

        switch (this.responseText.trim()) {
            case 'no_img':
                alert('error', 'No image was uploaded!');
                break;
            case 'inv_img':
                alert('error', 'Only JPG, PNG, and WEBP formats are allowed!');
                break;
            case 'inv_size':
                alert('error', 'Image size must be less than 2MB!');
                break;
            case 'upd_failed':
                alert('error', 'Image upload failed!');
                break;
            default:
                alert('success', 'New Image added!');
                carousel_picture_inp.value = '';
                get_carousel();
                break;
        }
    };

    xhr.onerror = function () {
        console.error('Request failed.');
    };

    xhr.send(data);
}


function get_carousel() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('carousel-data').innerHTML = this.responseText;
        
    };


    
    xhr.send('action=get_carousel');

}



function rem_image(val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (this.responseText == 1) {
            alert('success','Image removed!');
            get_carousel();
        } else {
            alert('error','Image not removed!');
        }
    };

    xhr.send('rem_image=' + val);
}




window.onload = function() {
   get_carousel();
  }

     