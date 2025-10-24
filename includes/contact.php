<?php
$pageTitle = "Contact";
include 'header.php';
?>

<section style="text-align:center;padding:50px;">
  <h2>Contact Us</h2>
  <p>Have questions or want to support a cause? Get in touch with us below.</p>

  <form action="#" method="post" style="max-width:500px;margin:auto;text-align:left;">
    <label>Name:</label><br>
    <input type="text" name="name" required style="width:100%;padding:10px;margin:8px 0;"><br>

    <label>Email:</label><br>
    <input type="email" name="email" required style="width:100%;padding:10px;margin:8px 0;"><br>

    <label>Message:</label><br>
    <textarea name="message" rows="5" required style="width:100%;padding:10px;margin:8px 0;"></textarea><br>

    <button type="submit" style="background:#5A827E;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;">
      Send Message
    </button>
  </form>
</section>

<?php include 'footer.php'; ?>