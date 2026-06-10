document.addEventListener('DOMContentLoaded', function() {
    get_bookings();
});

// Fetch bookings with search + pagination
function get_bookings(query = '', page = 1) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/bookings_record.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        if (this.status === 200) {
            let data = JSON.parse(this.responseText);

            // Fill table data
            document.getElementById('table-data').innerHTML = data.table_data;

            // Fill pagination
            document.getElementById('table-pagination').innerHTML = data.pagination;
        } else {
            console.error("Error fetching bookings");
        }
    };

    let data = 'get_bookings=1';
    if (query) data += '&search=' + encodeURIComponent(query);
    data += '&page=' + page;
    xhr.send(data);
}

// Search users dynamically
function search_user(query) {
    get_bookings(query, 1); // reset to page 1 when searching
}

// Handle pagination click
function change_page(page) {
    let search = document.getElementById('search_input').value;
    get_bookings(search, page);
}

function download(id){
    window.location.href = 'generate_pdf.php?gen_pdf=1&id=' + id;
}

