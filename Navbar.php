<?php /* Shared navigation partial; intentionally no document wrapper. */ ?>
<nav class="site-nav" aria-label="Main navigation">
<a class="brand" href="index.php">RentMap</a>
<div class="nav-links"><a href="index.php">Home</a><a href="about.php">About</a><a href="contact.php">Contact</a><a href="form.php">List a room</a></div>
</nav>
<style>
.site-nav{display:flex;justify-content:space-between;align-items:center;gap:18px;padding:16px max(18px,calc((100% - 1180px)/2));background:#173f5f}
.site-nav a{color:#fff;text-decoration:none}.site-nav .brand{font-size:23px;font-weight:700}
.site-nav .nav-links{display:flex;gap:20px;flex-wrap:wrap}
@media(max-width:600px){.site-nav{align-items:flex-start;flex-direction:column}}
</style>