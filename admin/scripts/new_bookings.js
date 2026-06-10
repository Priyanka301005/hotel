document.addEventListener('DOMContentLoaded', function() {
    get_bookings();
});

// ---------------- FETCH BOOKINGS ----------------
function get_bookings(query='') {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/new_bookings.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        document.getElementById('table-data').innerHTML = this.responseText;
    };

    let data = 'get_bookings=1';
    if(query) data += '&search=' + encodeURIComponent(query);
    xhr.send(data);
}

// ---------------- SEARCH BOOKINGS ----------------
function search_user(query){
    get_bookings(query);
}

// ---------------- UPDATE BOOKING STATUS ----------------
function send_action(id, action){
    var confirm_msg = action === 'cancel' ? 
                      "Are you sure you want to cancel this booking?" : 
                      "Assign this booking?";

    if(confirm(confirm_msg)){
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/new_bookings.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onload = function(){
            var message = this.responseText.trim();
            var msgBox = document.getElementById('msgBox');

            var alertType = (message.toLowerCase().includes("successfully")) ? 'alert-success' : 'alert-danger';
            
            msgBox.innerHTML = "<div class='alert " + alertType + "' style='" +
                               "position: fixed;" +
                               "top: 75px;" +
                               "right: 20px;" +
                               "min-width: 250px;" +
                               "z-index: 9999;" +
                               "'>" + message + "</div>";

            setTimeout(() => { msgBox.innerHTML = ""; }, 3000);

            get_bookings(); // Refresh table
        };

        xhr.send("action="+action+"&booking_id="+id);
    }
}

function cancel_booking(id){ send_action(id, 'cancel'); }
function assign_booking(id){ send_action(id, 'assign'); }