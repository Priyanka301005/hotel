<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>







<script>
 function alert(type, msg, position = 'body') {
    // Inject styles once
    if (!document.getElementById('custom-alert-style')) {
        const style = document.createElement('style');
        style.id = 'custom-alert-style';
        style.innerHTML = `
            .alert-wrapper {
               z-index: 9999;
              position: fixed;
             top: 70px;
             left: 88%;
             transform: translateX(-50%);
             min-width: 300px;
            }

            .custom-alert {
                min-width: 300px;
            }
        `;
        document.head.appendChild(style);
    }

    const bs_class = (type === 'success') ? 'alert-success' : 'alert-danger';

    // Create wrapper and alert
    const wrapper = document.createElement('div');
    wrapper.className = 'alert-wrapper';

    const alertEl = document.createElement('div');
    alertEl.className = `alert ${bs_class} alert-dismissible fade show custom-alert`;
    alertEl.setAttribute('role', 'alert');
    alertEl.innerHTML = `
        <strong class="me-3">${msg}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    wrapper.appendChild(alertEl);

    // Append
    if (position === 'body') {
        document.body.appendChild(wrapper);
    } else {
        const target = document.getElementById(position);
        if (target) target.appendChild(wrapper);
    }

    setTimeout(() => {
        wrapper.remove();
    }, 2000);
}






    function setActive ()
    {
         let navbar = document.getElementById('dashboard-menu');
         let  a_tags = navbar.getElementsByTagName('a');

         for(i=0; i<a_tags.length; i++)
         {
            let file = a_tags[i].href .split('/').pop();
            let file_name =  file.split('.')[0];

            if(document.location.href.indexOf(file_name) >=0)
            {
                a_tags[i].classList.add('active');
            }
            }
    }

    setActive();

</script>   