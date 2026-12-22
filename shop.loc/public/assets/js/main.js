(() => {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })
})();

window.addEventListener('scroll', function () {
    document.getElementById('header-nav').classList.toggle('headernav-scroll', window.scrollY > 135);
});

document.addEventListener('livewire:navigated', () => {
    const offcanvasCartEl = document.getElementById('offcanvasCart');
    const offcanvasCart = new bootstrap.Offcanvas(offcanvasCartEl);

    document.getElementById('cart-open').addEventListener('click', (e) => {
        e.preventDefault();
        document.querySelectorAll('.offcanvas-backdrop').forEach(el => el.remove());
        offcanvasCart.toggle();
    });

    document.querySelectorAll('.closecart').forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            offcanvasCart.hide();
            let href = item.dataset.href;
            document.getElementById(href).scrollIntoView();
        });
    });
});



$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('#top').fadeIn();
        } else {
            $('#top').fadeOut();
        }
    });

    document.addEventListener('livewire:navigated', () => {
        $('#top').click(function () {
            $('html, body').animate({ scrollTop: 0 }, 500);
            return false;
        });
    })

    document.addEventListener('livewire:navigated', () => {
        if ($(".owl-carousel-full").length) {
            $(".owl-carousel-full").owlCarousel({
                margin: 20,
                responsive: {
                    0: {
                        items: 1
                    },
                    500: {
                        items: 2
                    },
                    700: {
                        items: 3
                    },
                    1000: {
                        items: 4
                    }
                }
            });
        }
    });
});

toastr.options = {
    "closeButton": false,
    "debug": false,
    "newestOnTop": false,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "preventDuplicates": false,
    "onclick": null,
    "showDuration": "300",
    "hideDuration": "500",
    "timeOut": "4000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "slideDown",
    "hideMethod": "slideUp"
}