function booking_analytics(period = 1) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/dashboard.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        try {
            let data = JSON.parse(this.responseText);

            // update DOM
            document.getElementById('total_booking').textContent = data.total_booking;
            document.getElementById('total_pri').textContent = "₹" + (data.total_pri ?? 0);

            document.getElementById('active_bookings').textContent = data.active_bookings;
            document.getElementById('active_price').textContent = "₹" + (data.active_price ?? 0);

            document.getElementById('cancelled_bookings').textContent = data.cancelled_bookings;
            document.getElementById('cancelled_price').textContent = "₹" + (data.cancelled_price ?? 0);
        } catch (e) {
            console.error("Booking Analytics Error:", e, this.responseText);
        }
    };

    xhr.onerror = function () {
        console.error("Booking Analytics Request Failed");
    };

    xhr.send('booking_analytics=1&period=' + period);
}

function user_analytics(period) {
    period = period || 1;
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/dashboard.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        try {
            var data = JSON.parse(this.responseText);
            document.getElementById('total_new_reg').textContent = data.total_new_reg ? data.total_new_reg : 0;
            document.getElementById('total_queries').textContent = data.total_queries ? data.total_queries : 0;
            document.getElementById('total_reviews').textContent = data.total_reviews ? data.total_reviews : 0;
        } catch (e) {
            console.error("User Analytics Error:", e, this.responseText);
        }
    };

    xhr.onerror = function() {
        console.error("User Analytics Request Failed");
    };

    xhr.send('user_analytics=1&period=' + period);
}

window.onload = function () {
    booking_analytics();
    user_analytics();
};