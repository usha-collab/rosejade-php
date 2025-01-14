<!-- Footer area start here -->
 <style>
    /* Error messages for individual fields */
.error {
    color: red;
    font-size: 14px;
    margin-top: 5px;
}

/* General success message */
.success-message {
    color: green;
    font-size: 16px;
    font-weight: bold;
    margin-top: 10px;
    text-align: center;
}

/* General error message */
.error-message {
    color: red;
    font-size: 16px;
    font-weight: bold;
    margin-top: 10px;
    text-align: center;
}

 </style>
<footer class="footer-area secondary-bg ">
    <div class="footer__shape-regular-left wow slideInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
        <img src="assets/images/shape/footer-regular-left.png" alt="shape">
    </div>
    <div class="footer__shape-solid-left wow slideInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
        <img class="sway_Y__animation" src="assets/images/shape/footer-solid-left.png" alt="shape">
    </div>
    <div class="footer__shape-solid-right wow slideInRight" data-wow-delay="00ms" data-wow-duration="1500ms">
        <img class="sway_Y__animation" src="assets/images/shape/footer-regular-right.png" alt="shape">
    </div>
    <div class="footer__shape-regular-right wow slideInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
        <img src="assets/images/shape/footer-solid-right.png" alt="shape">
    </div>
    <div class="footer__shadow-shape">
        <img src="assets/images/shape/footer-shadow-shape.png" alt="shodow">
    </div>
    <div class="container">
        <div class="footer__wrp pt-100 pb-100">
            <div class="footer__item item-big wow fadeInUp text-justify" data-wow-delay="00ms"
                data-wow-duration="1500ms">
                <a href="index.php" class="logo mb-30">
                    <img src="assets/images/logo/foologo.png" alt="image">
                </a>
                <p> At Rosejade, we are committed to empowering small
                    businesses with
                    innovative funding solutions like Merchant Cash
                    Advances (MCA) and
                    tailored financial strategies. Your success is our
                    mission.</p>
                <!-- <div class="social-icon">
                        <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#0"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#0"><i class="fa-brands fa-youtube"></i></a>
                    </div> -->
            </div>
            <div class="footer__item item-sm wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <h4 class="footer-title">Quick Link</h4>
                <ul class="quick-link" style="padding-bottom:45px;">
                    <li><a href="index.php"><i class="fa-regular fa-angles-right me-1"></i>
                            Home </a></li>
                    <li><a href="about.php"><i class="fa-regular fa-angles-right me-1"></i>About
                            Us</a>
                    </li>
                    <li><a href="contact.php"><i class="fa-regular fa-angles-right me-1"></i>
                            Contact Us</a>
                    </li>
                    <!-- <li><a href="case.php"><i class="fa-regular fa-angles-right me-1"></i> Our Projects</a></li>
                        <li><a href="team.php"><i class="fa-regular fa-angles-right me-1"></i> Our Team</a></li> -->
                </ul>
            </div>
            <div class="footer__item item-sm2 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <h4 class="footer-title">Services</h4>
                <ul>
                    <li><a href="services/merchant-cash-advances.php"><i
                                class="fa-regular fa-angles-right me-1"></i>Merchant
                            Cash Advance</a></li>
                    <li><a href="services/line-of-credit.php"><i class="fa-regular fa-angles-right me-1"></i>Line
                            of Credit</a>
                    </li>
                    <li><a href="services/equipment-financing.php"><i
                                class="fa-regular fa-angles-right me-1"></i>Business
                            Equipment Financing</a>
                    </li>
                </ul>
            </div>

            <div class="footer__item item-big wow fadeInUp text-justify" data-wow-delay="400ms"
                data-wow-duration="1500ms">
                <h4 class="footer-title ">Subscribe to our Newsletter</h4>
                <p class="mb-20 mr-25">We will inform you about promotions and exclusive offers as well as new
                    teaching materials.</p>

                <div class="newsletter__form">
                    <form id="subscribeForm" >
                        <input type="email" id="subscribeEmail" name="email" placeholder="Enter Your E-mail" >
                       
                        <div class="btn-two">
                            <button type="submit" class="btn-subs">Subscribe <i
                            class="fa-regular fa-arrow-right-long pl-5"></i></button>
                        </div>
                      
                    </form>
                  
                </div>
                <div class="suberror" id="subemailError"></div>
                <div id="dataResponse"></div>
            </div>
        </div>
    </div>
    <div class="footer__copyright">
        <div class="container">
            <div class="d-flex gap-1 flex-wrap align-items-center justify-content-md-between justify-content-center">
                <p class="wow fadeInDown" data-wow-delay="00ms" data-wow-duration="1500ms">&copy; All Copyright
                    2025
                    by <a href="index.php">Rose Jade Inc.</a></p>
                <ul class="d-flex align-items-center gap-4 wow fadeInDown" data-wow-delay="200ms"
                    data-wow-duration="1500ms">
                    <li><a href="terms-condition.php">Terms & Condition</a></li>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Footer area end here -->
<button class="request-button" data-bs-toggle="modal" data-bs-target="#messageModal">
    <i class="fa-solid fa-comment"></i>
</button>
<!-- Back to top area start here -->
<div class="scroll-up">
    <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>

<div class="modal fade custom-modal" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="wow fadeInUp pb-2" data-wow-delay="00ms" data-wow-duration="1500ms">
                <img class="me-1" src="assets/images/icon/section-title.png" alt="icon">
            Request a Call</h5>
            
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <p class="wow fadeInUp pb-20" data-wow-delay="400ms" data-wow-duration="1500ms">Leave your contact info below for us to reach back to you</p>
                <form id="requestCallForm">
                    <div class="mb-3">
                        <input type="text" id="name" name="name"class="form-control" placeholder="Enter your name">
                        <div class="error" id="nameError"></div>
                    </div>
                    <div class="mb-3">
                        <input type="email" id="email" name="email"class="form-control" placeholder="Enter your email">
                        <div class="error" id="emailError"></div>
                    </div>
                    <div class="mb-3">
                        <input type="text" id ="contact" name="contact" class="form-control" placeholder="Enter your contact number">
                        <div class="error" id="contactError"></div>
                    </div>
                    <div class="mb-3">
                        <select class="form-control" id="business_age" name="business_age">
                            <option value="">Age of business</option>
                            <option value="less than 6 months">Less than 6 months</option>
                            <option value="6 months to 3 years">6 Months to 3 years</option>
                            <option value="more than 3 years">More than 3 years</option>
                        </select>
                        <div class="error" id="businessAgeError"></div>
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" class="form-check-input" id="agreement" name="agreement">
                        <label class="form-check-label" for="agreement" >I agree to receive calls and e-mails from
                            Rose Jade INC</label>
                            <div class="error" id="agreementError"></div>
                    </div>
                    <button type="submit" class="btn-one">Send Message <i
                    class="fa-regular fa-arrow-right-long"></i></button>
                </form>
                <div id="formResponse"></div>
            </div>
        </div>
    </div>
</div>



<!-- Back to top area end here -->

<!-- Jquery 3.7.0 Min Js -->
<script src="assets/js/jquery-3.7.1.min.js"></script>
<!-- Bootstrap min Js -->
<script src="assets/js/bootstrap.min.js"></script>
<!-- Mean menu Js -->
<script src="assets/js/meanmenu.js"></script>
<!-- Swiper bundle min Js -->
<script src="assets/js/swiper-bundle.min.js"></script>
<!-- Counterup min Js -->
<script src="assets/js/jquery.counterup.min.js"></script>
<!-- Wow min Js -->
<script src="assets/js/wow.min.js"></script>
<!-- Pace min Js -->
<script src="assets/js/pace.min.js"></script>
<!-- Magnific popup min Js -->
<script src="assets/js/magnific-popup.min.js"></script>
<!-- Nice select min Js -->
<script src="assets/js/nice-select.min.js"></script>
<!-- Isotope pkgd min Js -->
<script src="assets/js/isotope.pkgd.min.js"></script>
<!-- Waypoints Js -->
<script src="assets/js/jquery.waypoints.js"></script>
<!-- Script Js -->
<script src="assets/js/script.js"></script>
<script>
let messageModal;
window.addEventListener('DOMContentLoaded', () => {
    const messageModalElement = document.getElementById('messageModal');
    messageModal = new bootstrap.Modal(messageModalElement, {});
    setTimeout(() => {
        messageModal.show();
    }, 5000);
});

document.querySelector('.request-button').addEventListener('click', () => {
    messageModal.show();
});

document.getElementById('messageModal').addEventListener('hidden.bs.modal', function() {
    document.body.style.overflow = '';
    document.body.classList.remove('modal-open');
});
</script>

<script>

document.getElementById('requestCallForm').addEventListener('submit', function (e) {
    e.preventDefault();

    // Clear previous errors
    document.getElementById('nameError').textContent = '';
    document.getElementById('emailError').textContent = '';
    document.getElementById('contactError').textContent = '';
    document.getElementById('businessAgeError').textContent = '';
    document.getElementById('agreementError').textContent = '';
    const formResponse = document.getElementById('formResponse');
    formResponse.textContent = ''; // Clear the response message
    formResponse.className = ''; // Clear previous styles

    // Serialize form data
    const formData = new FormData(this);

    // Send AJAX request
    fetch('request-call.php', {
        method: 'POST',
        body: formData,
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'error') {
                // Display validation errors
                if (data.errors.name) {
                    document.getElementById('nameError').textContent = data.errors.name;
                    document.getElementById('nameError').classList.add('error');
                }
                if (data.errors.email) {
                    document.getElementById('emailError').textContent = data.errors.email;
                    document.getElementById('emailError').classList.add('error');
                }
                if (data.errors.contact) {
                    document.getElementById('contactError').textContent = data.errors.contact;
                    document.getElementById('contactError').classList.add('error');
                }
                if (data.errors.business_age) {
                    document.getElementById('businessAgeError').textContent = data.errors.business_age;
                    document.getElementById('businessAgeError').classList.add('error');
                }
                if (data.errors.agreement) {
                    document.getElementById('agreementError').textContent = data.errors.agreement;
                    document.getElementById('agreementError').classList.add('error');
                }

                // Display general response message
                //formResponse.textContent = 'Please fix the errors above.';
                formResponse.classList.add('error-message');
            } else if (data.status === 'success') {
                // Show success message and reset form
                formResponse.textContent = data.message;
                formResponse.classList.add('success-message');
                document.getElementById('requestCallForm').reset();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            formResponse.textContent = 'An error occurred. Please try again.';
            formResponse.classList.add('error-message');
        });
});


</script>
<script>
    
    document.addEventListener('DOMContentLoaded', function () {
    // Handle subscribe form
    const subscribeForm = document.getElementById('subscribeForm');
    if (subscribeForm) {
        subscribeForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const email = document.getElementById('subscribeEmail').value;
            console.log(email);
            const dataResponse = document.getElementById('dataResponse');

            // Clear previous messages
            dataResponse.textContent = '';

            // Prepare form data
            const formData = new FormData();
            formData.append('email', email);

            // AJAX request for subscription
            fetch('subscribe.php', {
                method: 'POST',
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'error') {
                        dataResponse.textContent = data.message;
                        dataResponse.classList.add('error-message');
                    } else if (data.status === 'success') {
                        dataResponse.textContent = data.message;
                        dataResponse.classList.add('success-message');
                        subscribeForm.reset();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    dataResponse.textContent = 'An error occurred. Please try again.';
                    dataResponse.classList.add('error-message');
                });
        });
    }
});


</script>

</body>

</html>