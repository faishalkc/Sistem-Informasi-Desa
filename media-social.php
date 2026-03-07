<style>
  .Medsos-Container {
    margin-top: 20px;
    margin-bottom: 10px;

  }

  .button {
    text-decoration: none;
    color: transparent;
    position: relative;
    font-size: 18px;

    transition: all 0.5s;
    margin-right: 15px;
    border-radius: 4px;
  }

  .button::before {
    color: white;
    font-family: 'Font Awesome 5 Brands';
    width: 32px;
    height: 32px;
    border-radius: 4px;
    top: 0;
    left: 0;
    position: absolute;
    display: flex;
    padding: 5px 10px;
    justify-content: center;
    align-items: center;
    transition: all 0.5s;
    box-sizing: border-box;
  }

  .facebook-button::before {
    content: '\f39e';
    background-color: #4267B2;

  }

  .youtube-button::before {
    content: '\f167';
    background-color: #FB000F;

  }

  .instagram-button::before {
    content: '\f16d';
    background-image: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d, #f56040, #f77737, #fcaf45, #ffdc80);

  }

  .whatsapp-button::before {
    content: '\f232';
    background-color: #25d366;

  }

  .button:hover::before {
    animation: anim 1s;
  }

  @keyframes anim {
    0% {
      transform: translateY(0) rotateY(0deg) scale(1);
    }

    50% {
      transform: translateY(-8px) rotateY(360deg) scale(0.8);
    }

    100% {
      transform: translateY(0) rotateY(0deg) scale(1);
    }
  }
</style>
<div class="Medsos-Container">
  <a href="https://www.facebook.com/desapunggurkecil/" class="button facebook-button"><i class="fab fa-facebook" aria-hidden="true"></i></a>
  <a href="https://www.youtube.com/" class="button youtube-button"><i class="fab fa-youtube" aria-hidden="true"></i></a>
  <a href="https://instagram.com/" class="button instagram-button"><i class="fab fa-instagram" aria-hidden="true"></i></a>
  <a href="https://api.whatsapp.com/send/?phone=6281255801381&text&type=phone_number&app_absent=0" class="button whatsapp-button"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
</div>