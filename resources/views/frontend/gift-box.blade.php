<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>Gift Box</title>
  <style>
  
  </style>
</head>
<body>

<div class="gift-container" id="giftbox-body" onclick="openGift(this)">
  <!-- Close Box -->
  <img src="img/gift/1.png" alt="Closed Box" class="gift-image closed-box">

  <!-- Open Box -->
  <img src="img/gift/2.png" alt="Open Box" class="gift-image open-box">

  <!-- Gift -->
  <img src="img/gift/3.png" alt="Money" class="gift-image money">
  
  <!-- Gift 40X -->
  <img src="img/gift/4.png" alt="Money" class="gift-image money">
</div>

<script>
  function openGift(el) {
    el.classList.toggle('open');
  }
</script>

</body>
</html>