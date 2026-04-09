<?php include('inc/header.php'); ?>

<style>
body {
    background-color: #fff;
}

.contact-wrapper {
    margin: 100px auto;
}

.contact-info h1 {
    font-family: serif;
    font-size: 3rem;
    margin-bottom: 30px;
}

.info-block {
    margin-bottom: 40px;
}

.info-block label {
    display: block;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #999;
    margin-bottom: 5px;
}

.info-block p {
    font-size: 1.1rem;
    color: #111;
}


.contact-form .form-control {
    border: none;
    border-bottom: 1px solid #e0e0e0;
    border-radius: 0;
    padding: 15px 0;
    margin-bottom: 30px;
    background: transparent;
}

.contact-form .form-control:focus {
    box-shadow: none;
    border-color: #000;
}

.btn-send {
    background: #000;
    color: #fff;
    border: none;
    padding: 15px 60px;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.8rem;
    transition: opacity 0.3s;
}

.btn-send:hover {
    opacity: 0.8;
    color: #fff;
}
</style>

<div class="container contact-wrapper">
    <div class="row g-5">

        <div class="col-lg-5 contact-info">
          <h1 style="font-family: 'Playfair Display', serif; color: var(--hot-pink); font-weight: 700; margin-bottom: 20px;">Get in touch.</h1>
         <p class="text-muted mb-5">We're here to help you shine. Send us a message!</p>
         

       <div class="info-block mb-4">
           <label style="text-transform: uppercase; letter-spacing: 2px; font-size: 0.75rem; color: var(--hot-pink); font-weight: 600; display: block; margin-bottom: 5px;">Customer Care</label>
          <p style="font-size: 1.1rem; color: #333;">hello@aurabeauty.com</p>
      </div>

      <div class="info-block mb-4">
          <label style="text-transform: uppercase; letter-spacing: 2px; font-size: 0.75rem; color: var(--hot-pink); font-weight: 600; display: block; margin-bottom: 5px;">Partnerships & Wholesale</label>
          <p style="font-size: 1.1rem; color: #333;">partners@aurabeauty.com</p>
       </div>

    <div class="info-block mb-4">
        <label style="text-transform: uppercase; letter-spacing: 2px; font-size: 0.75rem; color: var(--hot-pink); font-weight: 600; display: block; margin-bottom: 5px;">Our Studio</label>
        <p style="font-size: 1.1rem; color: #333; line-height: 1.6;">
            78 Radiance Blvd<br>
            New York, NY 10012
        </p>
    </div>

    <div class="info-block mt-5">
        <label style="text-transform: uppercase; letter-spacing: 2px; font-size: 0.75rem; color: #999; display: block; margin-bottom: 15px;">Follow our glow</label>
        <div class="social-links">
            <span style="margin-right: 20px; color: #333; font-weight: 500;">Instagram</span>
            <span style="margin-right: 20px; color: #333; font-weight: 500;">Pinterest</span>
            <span style="color: #333; font-weight: 500;">TikTok</span>
        </div>
    </div>
</div>
        <div class="col-lg-7">
            <form action="contact.php" method="POST" class="contact-form">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="NAME" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="EMAIL" required>
                    </div>
                </div>

                <input type="text" name="subject" class="form-control" placeholder="SUBJECT">

                <textarea name="message" class="form-control" rows="5" placeholder="MESSAGE" required></textarea>

                <button type="submit" class="btn btn-send">Send Message</button>
            </form>
        </div>

    </div>
</div>

<?php include('inc/footer.php'); ?>