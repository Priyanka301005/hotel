
  let general_data, contacts_data;

  let general_s_form  = document.getElementById('general_s_form');
  let site_title_inp = document.getElementById('site_title_inp');
  let site_about_inp = document.getElementById('site_about_inp');

 
  let contacts_s_form  = document.getElementById('contacts_s_form');

  let team_s_form  = document.getElementById('team_s_form');
  let member_name_inp = document.getElementById('member_name_inp');
  let member_picture_inp = document.getElementById('member_picture_inp');

  function get_general()
  {
                  
        let site_title = document.getElementById('site_title');
        let site_about = document.getElementById('site_about');



       

        let shutdown_toggle = document.getElementById('shutdown-toggle');


       


        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/setting_curd.php",true);

        // xhr.setRequestHeader('content-type','application/x-WWW-from-urlencoded');
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');


        // xhr.onload = function()
        // {
        //   general_data = JSON.parse(this.responseText);
            
        //   site_title.innerText =  general_data.site_title;
        //   site_about.innerText =  general_data.site_about;

        // }

        xhr.onload = function() {
      try {
           general_data = JSON.parse(this.responseText);
          site_title.innerText = general_data.site_title;
          site_about.innerText = general_data.site_about;

       

        // site_title.value = general_data.site_title;
        // site_about.value = general_data.site_about;


        document.getElementById('site_title_inp').value = general_data.site_title;
        document.getElementById('site_about_inp').value = general_data.site_about;


          if(general_data.shutdown == 0)
          {
            shutdown_toggle.checked = false;
            shutdown_toggle.value = 0;
          }
          else
          {
            shutdown_toggle.checked = true;
            shutdown_toggle.value = 1;

          }



      }  catch (e) {
      console.error('Failed to parse JSON:', this.responseText);
    }
    };


        // xhr.send('get_general');
        xhr.send('get_general=true');

  } 
  
  function upd_general(site_title_val, site_about_val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        var myModal = document.getElementById('general-s');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();

        if (this.status >= 200 && this.status < 300) {
            console.log('Server response:', this.responseText);
            if (this.responseText == 1) {
                alert('success', 'Changes saved!');
                get_general();
            } else {
                alert('error', 'No changes saved!');
            }
        } else {
            console.error('Failed to send data to the server. Status:', this.status, 'Response:', this.responseText);
        }
    };

    xhr.onerror = function() {
        console.error('Request failed.');
    };

    xhr.send('site_title=' + encodeURIComponent(site_title_val) + '&site_about=' + encodeURIComponent(site_about_val) + '&upd_general=true');
}

general_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    upd_general(site_title_inp.value, site_about_inp.value);
});




    function upd_shutdown(val)
    {
      let xhr = new XMLHttpRequest();
      xhr.open("POST", "ajax/setting_curd.php", true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

         xhr.onload = function() {
         if(this.responseText ==1 && general_data.shutdown == 0)
         {
            alert('success','site has been shutdown !');
            
         }
         else
         {
          alert('success','shutdown mode off !');
         }
         get_general();
         };


      xhr.send('upd_shutdown='+val);
  }
    

  function get_contacts() {
    let contacts_p_id = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'insta', 'tw'];
    let iframe = document.getElementById('iframe');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        contacts_data = JSON.parse(this.responseText);

        for (let i = 0; i < contacts_p_id.length; i++) {
            if (contacts_data[contacts_p_id[i]]) {
                document.getElementById(contacts_p_id[i]).innerText = contacts_data[contacts_p_id[i]];
            }
        }
      
        iframe.src = contacts_data.iframe;
        contacts_inp(contacts_data);        
    };

    xhr.send('get_contacts=true');
}


function contacts_inp(contacts_data) {
    let contacts_inp_id = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'insta_inp', 'tw_inp', 'iframe_inp'];

    // Check if contacts_data is defined and is an object
    if (!contacts_data || typeof contacts_data !== 'object') {
        console.error('contacts_data is undefined or not an object.');
        return;
    }

    for (let i = 0; i < contacts_inp_id.length; i++) {
        // Fetch element by ID
        const element = document.getElementById(contacts_inp_id[i]);
        const key = contacts_inp_id[i].replace('_inp', '');

        // Check if the element exists in the DOM and contacts_data has the key
        if (element && contacts_data[key] !== undefined) {
            console.log(`Filling ${contacts_inp_id[i]} with data: ${contacts_data[key]}`); // Debugging log
            element.value = contacts_data[key];
        } else {
            console.error(`Element with ID '${contacts_inp_id[i]}' not found in the DOM or data for key '${key}' is missing.`);
        }
    }
}

contacts_s_form.addEventListener('submit', function(e) 
{
    e.preventDefault();
    upd_contacts();
});
 


function upd_contacts() 
{
    let index = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'insta', 'tw', 'iframe'];
    let contacts_inp_id = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'insta_inp', 'tw_inp', 'iframe_inp'];

    let data_str = "";
    for (let i = 0; i < index.length; i++) {
        data_str += index[i] + '=' + encodeURIComponent(document.getElementById(contacts_inp_id[i]).value) + '&';
    }
    data_str += 'upd_contacts=true'; // Add a flag to indicate the update action

    console.log(data_str);

    // Send the data to the server
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (this.status >= 200 && this.status < 300) {
            console.log('Server response:', this.responseText);
            if (this.responseText == 1) {
                alert('success', 'Contact details updated successfully!');
                get_contacts(); // Refresh the contact details

                // Hide the modal
                var myModal = document.getElementById('contacts-s');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();
            } else {
                alert('error', 'Failed to update contact details.');
            }
        } else {
            console.error('Failed to send data to the server. Status:', this.status, 'Response:', this.responseText);
        }
    };

    xhr.onerror = function() {
        console.error('Request failed.');
    };

    xhr.send(data_str);
}

team_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_member();});
    

 function add_member() {
    let data = new FormData();
    data.append('name', member_name_inp.value);
    data.append('picture', member_picture_inp.files[0]);
    data.append('add_member', '1');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);

    xhr.onload = function () {
        var modalElement = document.getElementById('team-s');
        var modal = bootstrap.Modal.getInstance(modalElement);
        modal.hide();

        switch (this.responseText.trim()) {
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
                alert('success', 'New member added!');
                member_name_inp.value = '';
                member_picture_inp.value = '';
                get_members(); // Refresh the displayed members without full page reload
                break;
        }
    };

    xhr.onerror = function () {
        console.error('Request failed.');
    };

    xhr.send(data);
}


function get_members() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('team-data').innerHTML = this.responseText;
    };

    xhr.send('get_members=1');
}

function rem_members(val)
{
     let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/setting_curd.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
         if(this.responseText == 1)
         {
            alert('success','Member removed !');
            get_members();
         }
         else
         {
            alert('error','Failed to remove member !');
         }
    };

    xhr.send('rem_member='+val);
}



window.onload = function() {
    get_general();
    get_contacts();
//    get_team_data();
    get_members();
  }

     