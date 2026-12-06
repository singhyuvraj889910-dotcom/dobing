<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dobing : You are subscribed to the newsletter!</title>
    <meta property="og:title" content="dobing : You are subscribed to the newsletter!" />
    <meta property="og:image" content="logo-white.svg"/>
    
    <meta property="og:description" content="dobing : You are subscribed to the newsletter!">
    <meta name="description" content="dobing : You are subscribed to the newsletter!">
    
    

    <link rel="shortcut icon" href="logo-white.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,200..900;1,8..60,200..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">

<style>
:root {
--main-dark-1:#323a56;
--shadowed-1: #ccd1e5;
--light-1: #ffffff;
--acc-1: #e3353c;
--bg-foo-1: #333333;

--main-dark-2: #2a4a3a;
--shadowed-2: #b8c9b3;
--light-2: #f5f5dc;
--acc-2: #e88d18; 
--bg-foo-2: #4a4a4a;

--main-dark-3: #1f3f6e; 
--shadowed-3: #a6cde2; 
--light-3: #f0f8ff;
--acc-3: #ff6f61; 
--bg-foo-3: #3c3c3c; 

--main-dark-4: #4b4453;
--shadowed-4: #c1a8a9; 
--light-4: #fdf6f0; 
--acc-4: #7c5c93; 
--bg-foo-4: #424242; 

--main-dark-5: #6b4e2e; 
--shadowed-5: #d4b88f; 
--light-5: #fcf8e3; 
--acc-5: #4ca3a3; 
--bg-foo-5: #5a5a5a; 

--main-dark: #2e4a2a;
--shadowed: #c4d0b0;
--light: #f5f0e1;
--acc: #5a9e54;
--bg-foo: #2e4a2a;

--trs: all 300ms ease-out;

--s-3: calc(3px + 0,5px);
--s-5: 5px;
--s-8: calc(4px + 4px);
--s-10: 10px;
--s-15: 11px;
--s-20: 20px;
--s-30: 25px;
--s-40: 33px;
--s-50: 40px;
--s-60: 53px;
--s-70: calc(var(--s-60) + 20px);
--s-100: calc(80px + 17px);
--s-200: calc(80px*2 + var(--s-40));
--s-300: calc(80px*3 + var(--s-60));
--s-400: calc(80px*4 + var(--s-60));
--s-500: calc(80px*6);

--bor-radius: 20px;
--white: #ffff;
}

        
    *,
    *::before,
    *::after {
        border: none;
        box-sizing: border-box;
    }
    html,
    body {
      height: 100%;
      min-width: 320px;
    }

    body {
      direction: ltr;
      margin: 0;
      font-family: 'Source Serif 4', sans-serif!important;
      background-color: var(--background-white);
      color: var(--text-main);
    }


    img {
      display: block;
      max-width: 100%;
      height: auto;
    }
    .container {
      width: 100%;
      max-width: 1200px;
      padding-inline: 11px;
      margin: 0 auto;
    }
    a {
      color: inherit;
      text-decoration: none;
      white-space: normal;
      word-break: break-all;
    }
    .sec-block {
      padding-block: var(--s-50);
    }
    @media (min-width: 768px) {
      .sec-block {
        padding-block: 80px;
      }
    }

    .t-h1,
    .t-h2,
    .t-h3 {
      font-family: Viaoda Libre;
      font-weight: 800;
      word-break: break-word;
    }

    .t-h1 {
      font-size: 28px;
    }
    .t-h2 {
      font-size: 31px;
      margin-block: var(--s-10);
    }
    .t-h3 {
      font-size: 24px;
      margin-block: var(--s-5);
    }
     .t-h4 {
      font-size: 19px;
      margin-block: var(--s-5);
    }
    @media (min-width: 600px) {
      .t-h1 {
        font-size: 40px;
      }
      .t-h2 {
        font-size: 32px;
      }
       .t-h3 {
        font-size: 28px;
      }
    }
    .bor-radius {
      border-radius: var(--bor-radius);
      overflow: hidden;
    }

    .hov {
      transition: var(--trs);
    }
    .hov:hover {
      color: var(--acc);
    }



    .rand-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: max-content;
      min-width: 180px;
      text-align: center;
      cursor: pointer;
      position: relative;
      z-index: 1;
      padding-inline: var(--s-30);
      padding-block: var(--s-15);
      transition: var(--trs);
      text-decoration: none;
      font-size: 13px;
      font-weight: 700;
      border: none;
      outline: none;

        margin-top: 30px;
        display: inline-block;
    }

    @media (max-width: 550px) {
      .rand-btn {
        font-size: 16px;
        padding-inline: var(--s-10);
        margin-inline: auto;
        max-width: 265px;
        min-width: var(--s-200);
        white-space: normal;
        overflow-wrap: break-word;
      }
    }
    .rand-btn span{
      transition: var(--trs);
      display: block;
    }

   


.my-rand-btn-1 {
  background-color: transparent;
  border: 1px solid var(--light);
  color: var(--light);
  font-weight: bold;
}

.my-rand-btn-1:hover {
  background-color: var(--light);
  color: var(--main-dark);
}


.my-rand-btn-2 {
  background: linear-gradient(
    45deg,
    var(--acc),
    color-mix(in srgb, var(--acc) 80%, var(--main-dark))
  );
  color: var(--light);
  box-shadow: 0 var(--s-5) var(--s-10) rgba(0, 0, 0, 0.2);
  font-weight: bold;
}

.my-rand-btn-2:hover {
  background: linear-gradient(
    45deg,
    color-mix(in srgb, var(--acc) 80%, var(--main-dark)),
    var(--acc)
  );
  box-shadow: 0 var(--s-8) var(--s-15) rgba(0, 0, 0, 0.3);
  transform: translateY(-2px);
}


.my-rand-btn-3 {
  background-color: var(--light);
  color: var(--main-dark);
  border: 1px solid var(--light);
}

.my-rand-btn-3:hover {
  background-color: transparent;
  color: var(--light);
  border-color: var(--light);
}


.my-rand-btn-4 {
  background-color: transparent;
  color: var(--light);
  border: none;
  border-bottom: 2px solid var(--light);
  font-weight: bold;
  padding-bottom: var(--s-10);
}

.my-rand-btn-4::after {
  content: '';
  position: absolute;
  left: 50%;
  bottom: -2px;
  width: 0;
  height: 2px;
  background-color: var(--acc);
  transition: width var(--trs), left var(--trs);
}

.my-rand-btn-4:hover::after {
  width: 100%;
  left: 0;
}


.my-rand-btn-5 {
  background-color: transparent;
  color: var(--light);
  border: 2px solid var(--acc);
  overflow: hidden;
  position: relative;
  font-weight: bold;
}

.my-rand-btn-5::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: var(--acc);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform var(--trs);
  z-index: -1;
}

.my-rand-btn-5:hover::before {
  transform: scaleX(1);
}

.my-rand-btn-5:hover {
  color: var(--light);
}



        .masthead-x2 {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 2;
            background-color: var(--light);
            padding-block: var(--s-15);
            box-shadow: 0 var(--s-5) var(--s-10) rgba(0, 0, 0, 0.1);
        }

        .masthead-inner-x2 {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .site-logo-x2 {
            height: var(--s-40);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--s-5)
        }
        .site-logo-x2 img {
            height: 100%; 
            width: auto;
        }
        .site-logo-x2 span {
            margin-left: 4px;
        }
        
        .burger-icon-x2 {
            width: var(--s-40);
            height: var(--s-30);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            cursor: pointer;
            z-index: 1;
            padding: var(--s-5);
        }

        .burger-icon-x2 span {
            display: block;
            width: 100%;
            height: 3px;
            background-color: var(--main-dark);
            transition: var(--trs);
            font-size: 28px;
        }

        .burger-icon-x2.active span:nth-child(1) {
            transform: translateY(12px) rotate(45deg);
        }

        .burger-icon-x2.active span:nth-child(2) {
            opacity: 0;
        }

        .burger-icon-x2.active span:nth-child(3) {
            transform: translateY(-12px) rotate(-45deg);
        }

        
        .mobile-nav-overlay-x2 {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1;
            opacity: 0;
            visibility: hidden;
            transition: opacity var(--trs), visibility var(--trs);
        }

        .mobile-nav-overlay-x2.active {
            opacity: 1;
            visibility: visible;
        }

        
        .mobile-nav-x2 {
            position: fixed;
            top: 0;
            left: -100%;
            width: fit-content;
            height: 100%;
            background-color: var(--main-dark);
            z-index: 2;
            padding: var(--s-30) var(--s-20);
            transition: left var(--trs), opacity var(--trs);
            transition-duration: 1.0s;
            display: flex;
            flex-direction: column;
            opacity: 0;
        }
        @media (min-width: 550px) {
            .mobile-nav-x2 {
                width: 428px;
            }
        }
        .mobile-nav-x2.active {
            left: 0;
            opacity: 1;
        }

        
        .mobile-nav-close-x2 {
            position: absolute;
            top: var(--s-20);
            right: var(--s-20);
            width: var(--s-30);
            height: var(--s-30);
            background: transparent;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--s-30);
            color: var(--light);
            font-weight: bold;
        }

        .mobile-nav-x2-list {
            list-style: none;
            padding: 0;
            margin: var(--s-40) 0 0 0;
        }

        .mobile-nav-x2-item {
            margin-bottom: var(--s-20);
        }

        .mobile-nav-x2-link {
            display: block;
            padding: var(--s-10) 0;
            color: var(--shadowed);
            font-size: 22px;
            font-weight: bold;
            transition: color var(--trs);
        }

        .mobile-nav-x2-link:hover {
            color: var(--light);
        }

        .main-content-wrapper-x2 {
            padding-top: calc(var(--s-15) * 2 + var(--s-40));
        }


.banner-x2 {
    padding-block: var(--s-100) var(--s-60);
    background-image: url('files/img/bg.jpg');
    
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    color: var(--light);
    position: relative;
    z-index: 1;
}
.banner-x2::before {
    position: absolute;
    content: "";
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(
    ellipse at center,
    rgba(0, 0, 0, 0) 0%,
    rgba(0, 0, 0, 0) 20%,
    rgba(0, 0, 0, 0.5) 75%, 
    rgba(0, 0, 0, 0.7) 100% 
  );
    mix-blend-mode: multiply;
    z-index: 2;
}

.banner-x2__flex {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--s-40);
    position: relative;
    z-index: 2;
}
@media (min-width:550px) and (max-width: 767px) {
    .banner-x2__flex {
        width:80%;
        margin-inline: auto;
    }
}
.banner-x2__flex-one {
    flex:1;
}
.banner-x2__flex-one.first {
    background-color: var(--main-dark);
    padding: var(--s-30) var(--s-20);
    text-align: center;
}
.banner-x2__flex-one.first h1 {
    text-align: center;
    margin-bottom: var(--s-20);
}
.banner-x2__flex-right {
    text-align: center;
}
.banner-x2__flex-right-tit {
    font-size: 22px;
    margin-bottom: var(--s-15);
}
@media (min-width: 992px) {
    .banner-x2__flex-one.first h1 {
        text-align: left;
    }
    .banner-x2__flex {
        flex-direction: row-reverse;
        gap: 270px;
        align-items: flex-end;
        padding-inline: var(--s-30);
    }
    .banner-x2__flex-one.first {
        padding: var(--s-30) var(--s-40);
        padding-bottom: var(--s-100);
        text-align: left;
    }
    .banner-x2__flex-right {
        text-align: right;
    }
    .banner-x2__flex-right-tit {
        font-size: 40px;
    }
    .banner-x2__flex-one.second__row-reverse .banner-x2__flex-right {
        text-align: left;
    }
    .banner-x2__flex-one.second__row-reverse .banner-x2__flex-right-contacts {
        justify-content: flex-start;
    }
}

.banner-x2__flex-right-contacts {
    display: flex;
    justify-content: flex-end;
    gap: 16px;
}
.banner-x2__flex-right-icon {
    display: inline-block;
    width: var(--s-40);
    height: var(--s-40);

    border: 1px solid transparent;
    border-radius: 50%;
    padding: var(--s-5);
    transition: var(--trs);
}
.banner-x2__flex-right-icon svg {
    width: 100%;
    height: 100%;
}
.banner-x2__flex-right-icon:hover{
    border-color: var(--light);
}
.banner-x2__subtext {
    margin-block: 16px;
}



.banner-x2__rand {
    background-image: url(files/img/gallery.jpg);
   
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    
}
@media (max-width: 991) {
    .banner-x2__rand {
        padding-block: var(--s-30);
    }
}
.banner-x2__rand-sub {
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: var(--trs);
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: var(--s-20);
}
.banner-x2__rand-sub::before{
    content: "";
    inset: 0;
    background-color: #0204069e;

    position: absolute;
    z-index: -1;
    opacity:0;
    transition: var(--trs);
}
.banner-x2__rand-sub:hover {
    opacity: 1
}
.banner-x2__rand-sub:hover::before{
    opacity: 1
}

.banner-x2.false .banner-x2__flex-right {
    display: none;
}
.banner-x2.true .banner-x2__rand {
    display: none;
}

.banner-x2.false .banner-x2__flex {
    align-items: stretch;
}
.banner-x2.false .banner-x2__flex-one {
    display: flex;
    flex-direction: column;
    flex: 1 1 0;
}

@media (min-width: 992px) {
    .banner-x2.false .banner-x2__flex {
        gap: var(--s-100);
    }
    .banner-x2.false .banner-x2__flex-one.zwei {
        flex: 1.5;
    }
}
.banner-x2__rand-border {
    width: 85%;
    height: 85%;
    border: 15px solid var(--light);
    background-color: transparent;
}

.flex-wrapper {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}


.feaches-x2 {
    width: 100%;
    background-color: var(--light);
}
.feaches-x2 h2 {
    text-align: center;
}
.feaches-x2__list {
    display: grid;
    grid-template-columns: 1fr;
    list-style: none;
    margin: 0;
    padding: 0;
    justify-items: center;
}
@media (min-width: 768px) {
    .feaches-x2__list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 80%;
        margin-inline: auto;
    }
}

.feaches-x2__item {
    background-color: var(--white);
    box-shadow: 0 var(--s-5) var(--s-15) rgba(0, 0, 0, 0.1);
    padding: var(--s-30);
    position: relative;
    margin: var(--s-20);
}
@media (min-width:550px) and (max-width: 767px) {
    .feaches-x2__item {
        width: 428px;
        margin-inline: auto;
    }
}
@media (min-width:768px) {
    .feaches-x2__item {
        width: 80%;
    }
}

.feaches-x2__list.true .feaches-x2__item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: var(--s-10);
    height: 100%;
    background-color: var(--main-dark);
    transition: var(--trs);
}
.feaches-x2__list.false .feaches-x2__item::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: var(--s-10);
    width: 100%;
    background-color: var(--main-dark);
    transition: var(--trs);
}
.feaches-x2__list.false .feaches-x2__item:hover::before,
.feaches-x2__list.true .feaches-x2__item:hover::before  {
    background-color: var(--acc);
}
.feaches-x2__list.false .feaches-x2__item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}


.feaches-x2__icon-wrapper {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background-color: var(--shadowed);
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: var(--s-20);
    overflow: hidden;
    position: relative;
}

.feaches-x2__icon-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        45deg,
        var(--acc),
        var(--shadowed)
    );
    opacity: 0.7;
    mix-blend-mode: multiply;
}

.feaches-x2__icon-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    z-index: 1;
}


.feaches-x2__description {
    font-size: var(--s-15);
    color: var(--main-dark);
    line-height: 1.5;
    margin-bottom: var(--s-20);
}

.feaches-x2__read-more {
    display: flex;
    align-items: center;
    color: var(--main-dark);
    font-size: var(--s-20);
    margin-top: var(--s-10);
}

.feaches-x2__read-more::after {
    content: '►';
    display: inline-block;
    margin-left: var(--s-5);
    font-size: inherit;
    line-height: 1;
    transition: var(--trs);
}
.feaches-x2__list.false .feaches-x2__read-more {
    display: none;
}
.feaches-x2__read-more:hover::after {
    color: var(--acc)
}




.develop-x2 {
    width: 100%;
    background-color: var(--main-dark);
}
.develop-x2 h2 {
    text-align: center;
    margin-bottom: var(--s-40);
    color: var(--light)
}

.develop-x2__list {
    display: grid;
    grid-template-columns: 1fr;
    width: 100%;
}
.develop-x2__item {
    margin: var(--s-20);
}

.develop-1,
.develop-6  {
    display: none;
}
.develop-x2__item.develop-2,
.develop-x2__item.develop-3,
.develop-x2__item.develop-5 {
    padding: var(--s-20);
}
.develop-x2__item.develop-2 {
    background-color: var(--acc);
    color: var(--light)
}
.develop-x2__item.develop-3 {
    background-color: var(--shadowed);
    color: var(--main-dark)
}
.develop-x2__item.develop-5 {
    background-color: var(--white);
    color: var(--main-dark)
}
.develop-x2__pic {
    width: 100%;
    height: 100%;
}
.develop-x2__pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.develop-x2__item-icon {
    width: 80px;
    height: 80px;
}
.develop-x2__item-icon svg {
    width: 100%;
    height: 100%;
}
.develop-x2__description { 
    margin-top: var(--s-20);
}
@media (min-width: 550px) and (max-width: 767px) {
    .develop-x2__list {
        width: 80%;
        margin-inline: auto;
    }
    .develop-x2__item.develop-4 {
        height: var(--s-200);
    }
}
@media (min-width: 768px) and (max-width: 991px) {
    .develop-x2__description {
        font-size: 15px;
    }
    .develop-x2__item-icon {
        width: var(--s-50);
        height: var(--s-50);
    }

}
@media (min-width: 768px) {
    .develop-x2__list {
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: 400px 0 400px;
    }
    .develop-x2__item {
        margin: 0;
    }
    .develop-1,
    .develop-6 {
        display: block;
        grid-row: 1/ span 2
    }
    .develop-4 {
        grid-row: 2/span 2
    }
}   

.border-bg-class {
    width: 80%;
    height: 80%;
    padding: 20px;
    transition: var(--trs);
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    border: var(--s-15) solid transparent;
}

.border-bg-class:hover {
    border-color: var(--light);
}

.black-bg {
    position: relative;
    z-index: 0;
}
.black-bg::before{
    content: "";
    inset: 0;
    background-color: #0204069e;

    position: absolute;
    z-index: 1;
    opacity:0;
    transition: var(--trs);
}
.black-bg:hover::before{
    opacity: 1;
}

.develop-x2__subIcon {
    width: 80px;
    height: 80px;
    scale: 0;
    transition: var(--trs);
    transition-duration: 0.7s;
}
.develop-x2__subIcon svg {
    width: 100%;
    height: 100%;
}
.develop-x2__item:hover .develop-x2__subIcon {
    scale: 1;
}







.weare {
    background-color: var(--shadowed);
    padding-top: 80px;
    width: 100%;
}
.weare__flex {
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 1;
}
.weare__flex::before {
    content: "";
    position: absolute;
    left: -10px;
    bottom: 40px;
    width: 270px;
    height: 118px;
    z-index: -1;
    background-color: var(--acc);
}
.weare__flex::after {
    content: "";
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    width: 270px;
    height: 118px;
    z-index: -1;
    background-color: var(--acc);
}
@media (min-width: 550px) and (max-width: 767px) {
    .weare__flex {
        width: 70%;
        margin-inline: auto;
    }
    .weare__flex::after {
        right: +76px;
        }
        
    .weare__flex::before {
        left: +76px;
        }
}
@media (min-width: 768px) {
    .weare__flex {
        flex-direction: row;
        width: 80%;
        margin-inline: auto;
        align-items: stretch;
    }
    .weare__flex::after {
        right: +76px;
        }
        
    .weare__flex::before {
        left: +76px;
        }
}
@media (min-width: 992px) {
    .weare__flex {
        width: 70%;
    }
}
.weare__item {
    flex: 1;
}
.weare__item-pic {
    width: 100%;
    flex: 1 1 0;
    display: none;
}
@media (min-width: 992px) {
    .weare__item-pic {
        display: flex;
        justify-content: center;
        align-items: center;
    }
}
.weare__item-pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.weare__item-desc {
    padding: var(--s-20);
    display: flex;
    flex-direction: column;
    gap: var(--s-20);
    background-color: var(--white);
}
@media (min-width: 992px) {
   .weare__item-desc {
        padding: var(--s-30);
    } 
}
.weare .rand-btn {
    color: var(--main-dark);
    border-color: var(--main-dark);
}






.servs-x2 {
    background-image:
        linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.5) 100%),
        url(files/img/bg.jpg);
    
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    color: var(--white);
    background-attachment: fixed;
}
.servs-x2__wr {
    display: flex;
    flex-direction: column;
    gap: var(--s-20);
}
@media (min-width: 768px) {
    .servs-x2__wr {
        width: 80%;
        margin-inline: auto;
    }
}
.servs-x2__fl {
    display: flex;
    flex-direction: column;
    align-items: center;
}
@media (min-width: 550px) and (max-width: 767px) {
    .servs-x2__fl {
        width: 70%;
        margin-inline: auto;
    }
}
@media (min-width: 768px) {
    .servs-x2__fl {
        flex-direction: row;
        align-items: normal;
    }
}
.servs-x2__fl-accBlock {
    width: 270px;
    min-width: 270px;
    max-width: 270px;
    flex: none;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: var(--s-20);
    padding: var(--s-30);
    background-color: var(--acc);
}
@media (max-width: 550px) {
    .servs-x2__fl-accBlock {
        width: 100%;
        min-width: unset;
        max-width: unset;
    }
}
.servs-x2__fl-icon {
    width: var(--s-70);
    height: var(--s-70);
    border: 1px solid transparent;
    transition: var(--trs);
    padding: 13px;
    border-radius: 50%;
}
.servs-x2__fl-icon svg {
    width: 100%;
    height: 100%;
}
.servs-x2__fl-textBlock {
    padding: var(--s-30);
    text-align: center;
}
@media (min-width: 768px){
    .servs-x2__fl-textBlock {
        text-align: left;
    }
}
.servs-x2_titel {
    font-size: var(--s-20);
    margin-bottom: var(--s-20);
}
.servs-x2__fl-textBlock-bottom {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}
.servs-x2__fl-textBlock-bottom-item {
    padding: var(--s-30) var(--s-20);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--s-20);
}
@media (min-width: 992px){
    .servs-x2__fl-textBlock-bottom {
        display: flex;
        flex-direction: row;
        justify-content: flex-start;
        gap: var(--s-15);
        text-align: left;
    }
    .servs-x2__fl-textBlock-bottom-item {
        align-items: start;
    }
}

.servs-x2__fl-accBlock:hover .servs-x2__fl-icon, 
.servs-x2__fl-textBlock:hover .servs-x2__fl-icon,
.servs-x2__fl-textBlock-bottom-item:hover .servs-x2__fl-icon {
    border-color: var(--white)
}




.waren-x2 {
    padding-top: var(--s-100);
    background-color: var(--shadowed);
}
.waren-x2__mainPhoto {
    width: 90%;
    max-width: 90%;
    height: var(--s-300);
    max-height: var(--s-300);
    margin-inline: auto;
    position: relative;
    z-index: 1;
    margin-bottom: var(--s-50);
}
@media (min-width: 550px) and (max-width: 991px) {
    .waren-x2__mainPhoto {
        width: 80%;
        max-width: 80%;
    }
}
@media (min-width: 992px) {
    .waren-x2__mainPhoto {
        width: 584px;
        max-width: 584px;
        height: 400px;
        max-height: 400px;
        margin-bottom: var(--s-100);
    }
}

.waren-x2__mainPhoto::before {
    content: "";
    position: absolute;
    top: -10%;
    left: -10px;
    width: 70%;
    height: 120%;
    background-color: var(--acc);
    z-index: -1;

}
@media (min-width: 992px) {
    .waren-x2__mainPhoto::before {
        left: -10%;
    }
}
.waren-x2__mainPhoto img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}




.waren-x2__saleBox {
    background-color: var(--white);
    padding: var(--s-30);
}
@media (min-width:550px) and (max-width: 767px) {
    .waren-x2__saleBox {
        width: 70%;
        margin-inline: auto;
    }
}
@media (min-width: 768px) {
    .waren-x2__saleBox {
        width: 45%;
        float: right;
        margin-left: var(--s-20);
        margin-bottom: var(--s-20);
    }
}
.waren-x2__desc {
    padding-top: var(--s-50);
}
.waren-x2__desc .rand-btn {
    max-width: 100%;
}
.waren-x2__desc .my-rand-btn-3 {
    background-color: var(--main-dark);
    color: var(--white);
    border: 1px solid var(--main-dark);
}
.waren-x2__desc .my-rand-btn-3:hover {
    background-color: var(--light);
    color: var(--main-dark);
}

.waren-x2__desc .my-rand-btn-1 {
    border: 1px solid var(--main-dark);
    color: var(--main-dark);
    font-weight: bold;
}
.waren-x2__desc .my-rand-btn-1:hover {
    border-bottom: 1px solid var(--shadowed);
}
.waren-x2__desc .my-rand-btn-4 {
    color: var(--acc);
    border: 1px solid transparent;
    border-bottom-color: var(--acc);
}
.waren-x2__desc .my-rand-btn-4:hover {
    border-color: var(--acc);
}
.waren-x2__desc  .my-rand-btn-5 {
    color: var(--acc)
}
.waren-x2__desc  .my-rand-btn-5:hover {
    color: var(--white)
}
.waren-x2__rating {
    margin-bottom: var(--s-20);
}



.waren-x2__salePrise {
    overflow: hidden;
    width: max-content;
    margin-right: auto;
    position: relative;
    z-index: 1;
    margin-top: var(--s-40);
}
.waren-x2__salePrise::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -15%;
    right: -10%;
    width: 70%;
    height: 130%;
    background-color: var(--acc);

}
.waren-x2__salePrise-wrapper {
    width: 100%;
    background-color: var(--white);
    padding: var(--s-30) var(--s-50);

}
.waren-x2__salePrise-span:first-child {
    font-size: var(--s-30);
    font-weight: 800;
    margin-right: var(--s-5);
    color: var(--main-dark)
}
.waren-x2__salePrise-span:last-child {
    font-size: 25px;
    font-weight: 800;
    color: var(--acc);
}




.mitglids-x2 {
    background-color: var(--main-dark);
}
.mitglids-x2__main-flex {
    display: flex;
    flex-direction: column;
    gap: var(--s-20)
}

@media (min-width: 992px) {
    .mitglids-x2__main-flex {
        flex-direction: row;
    }
    .mitglids-x2__main-flex-item {
        flex:1;
    }
    .mitglids-x2__main-flex-item:last-child {
        padding: var(--s-20);
    }
}
.mitglids-x2__main-flex-item:last-child {
    color: var(--light);
}
.mitglids-x2__list {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--s-20);
  }

 @media (min-width: 550px) {
  .mitglids-x2__list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: repeat(9, var(--s-50));
  }
}
 @media (min-width: 650px) {
  .mitglids-x2__list {
    width: 80%;
    margin-inline: auto;
  }
}
 @media (min-width: 768px) {
  .mitglids-x2__list {
    width: 70%;
  }
}
@media (min-width: 992px) {
  .mitglids-x2__list {
    width: 100%;
  }
}
.mitglids-x2__item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: var(--s-15);
    color: var(--main-dark);
    background-color: var(--light);
    padding: var(--s-20);
    padding-top: var(--s-30);
    position: relative;
    z-index: 1;
}
@media (min-width: 550px) {
    .mitglids-x2__item:nth-child(1) {
        grid-row: 1/span 4;
    }
    .mitglids-x2__item:nth-child(2) {
        grid-row: 2/span 4;
    }
     .mitglids-x2__item:nth-child(3) {
        grid-row: 5/span 4;
    }
    .mitglids-x2__item:nth-child(4) {
        grid-row: 6/span 4;
    }
}
.mitglids-x2__item::before{
    position: absolute;
    content: "";
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    height: 90%;
    border: 10px solid transparent;
    transition: var(--trs)
}
.mitglids-x2__item:hover::before {
    border-color: var(--main-dark);
}
.mitglids-x2__item-ava {
    width: calc(var(--s-50) + var(--s-30));
    height: calc(var(--s-50) + var(--s-30));
    border-radius: 50%;
    overflow: hidden;
}
.mitglids-x2__item-ava img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.mitglids-x2__item:hover .mitglids-x2__item-ava {
    border-color: var(--light);
}
.mitglids-x2__item-data h4 {
    margin-bottom: var(--s-10);
}
.mitglids-x2__data {
    color: var(--acc);
}
@media (min-width: 992px) {
    .mitglids-x2__main-flex-item .mitglids-x2__tit {
        margin-top: var(--s-50);
    }
}
.mitglids-x2__text-list {
    padding: 0;
    margin: 0;
    list-style: none;
}
.mitglids-x2__text-list-item {
    margin-bottom: var(--s-15);
}






.ques-x2  {
    background-image:
        linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.5) 100%),
        url(files/img/bg-2.jpg);
    
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background-attachment: fixed;
}
@media (min-width: 768px) {
  .ques-x2-wrapper {
    display: flex;
    flex-direction: row-reverse;
    gap: var(--s-20);
    width: 80%;
    margin-inline: auto;
  }
  body.rtl .ques-x2-wrapper {
    margin-right: auto;
    flex-direction: row;

  }
  .ques-x2-wrapper.decor-true {
    width: 100%;
  }
  .ques-x2-wrapper.decor-true .faq-zone-decor {
    display: flex;
    flex: 1;
    justify-content: center;
    padding: var(--s-15);
    padding-top: 0;
    position: relative;
    z-index: 1;
  }
}
@media (min-width: 992px) {
  body.rtl .ques-x2-wrapper {
    width: 80%;

  }
}

.ques-x2__box {
    position: relative;
    width: 100%;
    flex: 3;
    z-index: 1;
}
.ques-x2__box-item {
    margin-bottom: var(--s-10);
}

[id*="open-faq"],
[id*="close-faq"] {
    display: block;
    margin: 0 auto;
    position: relative;
    width: 99%;
    color: var(--light);
    border: 1px solid transparent;
    transition: var(--trs);
    border-bottom-color: var(--light);
}

[id*="close-faq"] {
    display: none;
}
[id*="open-faq"]:hover,
[id*="open-faq"]:focus {
  border-bottom-color: var(--acc);
}

.ques-x2__box a {
  font-size: 19px;
    font-weight: 700;
    padding-block: var(--s-20);
    padding-inline: var(--s-20);
    text-decoration: none;
    text-shadow: none;
    margin-bottom: var(--s-5);
    word-break: break-word;
}
@media (min-width: 991px) {
  .ques-x2__box a {
      font-size: 22px;
  }
}


[id*="open-faq"]:after,
[id*="close-faq"]:after {
    content: "";
    border-left: var(--s-10) solid transparent;
    border-right: var(--s-10) solid transparent;
    border-top: var(--s-10) solid var(--light);
    position: absolute;
    right: var(--s-10);
    top: 45%;
    z-index: 8;
    transform: rotate(-90deg);
    -webkit-transform: rotate(-90deg);
}
@media (min-width: 991px) {
  [id*="open-faq"]:after,
  [id*="close-faq"]:after {
    right: var(--s-20);
  }
}
.targ-x2 {
    display: block;
    top: 0;
    left: 0;
    position: fixed;
}

.ques-x2__answer {
    color: var(--light);
    height: 0;
    margin: 1px auto var(--s-10);
    padding: 0 var(--s-20);
    position: relative;
    overflow: hidden;
    width: 99%;
    transform: translateY(calc(-1 * var(--s-40)));
    transition: opacity 0.3s, transform 0.5s;
}

.ques-x2__box span:target~.ques-x2__answer {
    display: block;
    height: auto;
    padding: var(--s-20);
    margin: 2px auto var(--s-15);
    margin-left: var(--s-30);

    transform: translateY(0);
}

.ques-x2__box span:target~[id*="close-faq"] {
    display: block;
    color: var(--light);
}

.ques-x2__box span:target~[id*="open-faq"] {
    display: none;
}

.ques-x2__box span:target~[id*="close-faq"]:after {
    border-top: var(--s-10) solid var(--light);
    transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
}
body.rtl .ques-x2__box-item a {
    padding-inline: 70px var(--s-20);
} 








.writeDaten {
    background-color: var(--shadowed);
}
.writeDaten__wrapper {
    position: relative;
    z-index: 1;
}

.writeDaten__photo {
    width: 55%;
    height: calc(var(--s-300) + var(--s-50));
    display: none;
}
@media (min-width: 768px) {
    .writeDaten__photo {
        display: block;
    }
    body.rtl .writeDaten__photo {
        display: block;
        margin-right: auto;
    }
}
.writeDaten__photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.addBlock {
    min-height: 0;
}
.writeDaten__form-wrapper {
        background-color: var(--light);
        padding: var(--s-30);
        width: 100%;
    }
@media (min-width: 550px) {
    .writeDaten__form-wrapper {
        width: 80%;
        margin-inline: auto;
    }
    .addBlock {
        min-height: 0;
    }
}
@media (min-width: 768px) {
    .writeDaten__form-wrapper {
        position: absolute;
        top: 70%;
        left: 40%;
        width: 50%;
    }
}
.writeDaten__form-wrapper:after{
    position: absolute;
    content: "";
    bottom: calc(-1*var(--s-30));
    right: calc(-1*var(--s-10));
    width: 50%;
    height: 50%;
    background-color: var(--acc);
    z-index: -1;
}
@media (min-width: 555px) {
    .writeDaten__form-wrapper:after {
        right: 0;
    }
    body.rtl .writeDaten__form-wrapper:after {
        right: calc(-1*(var(--s-30)));
    }
}
@media (min-width: 768px) {
    .writeDaten__form-wrapper:after {
        right: calc(-1*(var(--s-30)));
    }
}
.writeDaten__form{
    display: flex;
    flex-direction: column;
    width: 100%;
    padding: var(--s-20) var(--s-10);
    margin-inline: auto;
}
@media (min-width: 768px) {
    .agencyForm{
        padding: var(--s-20);
    }
}

.writeDaten__form .input-control-panel_block,
.writeDaten__form .textarea-control-panel_block
 {
    width: 100%;
    padding: var(--s-5) var(--s-15);
    margin-bottom: var(--s-15);
    font-size: 13px;
    outline: none;
    border-bottom: 2px solid var(--main-dark);
    background-color: transparent;
    box-sizing: border-box;

}

.writeDaten__formlabel {
    color: var(--main-dark);
    margin-left: var(--s-15);
    margin-bottom: 2px;
    font-size: 13px;
    font-weight: 700;
}
.writeDaten__form .input-control-panel_block::placeholder,
.writeDaten__form .textarea-control-panel_block::placeholder
{
    color: gray;
    width: 100%;
    font-size: 13px;
    margin-bottom: var(--s-5);
}

.writeDaten__form .textarea-control-panel_block {
    height: 66px;
    margin-bottom: var(--s-5);
}
.writeDaten__agrimmenet {
    margin-block: var(--s-5) var(--s-30);
    color: var(--main-dark);
}
.writeDaten__agrimmenet .writeDaten__agrimmenet-input {
    transition: var(--trs);
}
.writeDaten__agrimmenet .writeDaten__agrimmenet-input:checked {
    accent-color: var(--acc);
}
.writeDaten__agrimmenet label {
    color: var(--main-dark);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: var(--s-5);
}

.writeDaten__agrimmenet-link {
    font-weight: 700;
    text-decoration: none;
    color: gray;
    transition: var(--trs);
    text-decoration: underline;
    text-underline-offset: 3px;
}
.writeDaten__agrimmenet-link:hover {
    color: var(--acc);
}
.writeDaten__form.my-interactive-btn  {
  margin-inline: auto;
}

@media (max-width: 499.98x) {
  .design-agency-form-block {
    width: 80%;
  }
  
}


.writeDaten__form .rand-btn {
    max-width: 100%;
}
.writeDaten__form .my-rand-btn-1 {
  background-color: #e3353c5e;
  border: 1px solid var(--acc);
  color: var(--main-dark);
  font-weight: bold;
}

.writeDaten__form .my-rand-btn-1:hover {
  background-color: var(--acc);
  color: var(--light);
}


.writeDaten__form .my-rand-btn-2 {
  background-color: var(--acc); 
  color: var(--light); 
  box-shadow: 0 var(--s-5) var(--s-10) rgba(0, 0, 0, 0.2);
  font-weight: bold;
}

.writeDaten__form .my-rand-btn-2:hover {
  background-color: color-mix(in srgb, var(--acc) 85%, var(--main-dark));
  box-shadow: 0 var(--s-8) var(--s-15) rgba(0, 0, 0, 0.3);
  transform: translateY(-2px);
}


.writeDaten__form .my-rand-btn-3 {
  background-color: var(--main-dark);
  color: var(--light);
  border: 1px solid var(--main-dark);
}

.writeDaten__form .my-rand-btn-3:hover {
  background-color: transparent;
  color: var(--main-dark); 
  border-color: var(--acc); 
}


.writeDaten__form .my-rand-btn-4 {
  background-color: transparent;
  color: var(--acc);
  border: none;
  border-bottom: 2px solid var(--shadowed);
  border-radius: 0;
  font-weight: bold;
  padding-bottom: var(--s-10);
}

.writeDaten__form .my-rand-btn-4::after {
  content: '';
  position: absolute;
  left: 50%;
  bottom: -2px;
  width: 0;
  height: 2px;
  background-color: var(--acc);
  transition: width var(--trs), left var(--trs);
}

.writeDaten__form .my-rand-btn-4:hover::after {
  width: 100%;
  left: 0;
}
.my-rand-btn-4:hover {
  color: var(--main-dark);
}


.writeDaten__form .my-rand-btn-5 {
  background-color: #e3353c5e;
  color: var(--main-dark); 
  border: 2px solid var(--acc);
  overflow: hidden;
  position: relative;
  font-weight: bold;
}

.writeDaten__form .my-rand-btn-5::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: var(--acc);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform var(--trs);
  z-index: -1;
}

.writeDaten__form .my-rand-btn-5:hover::before {
  transform: scaleX(1);
}

.writeDaten__form .my-rand-btn-5:hover {
  color: var(--light); 
}




.theysay-x2 {
    background-color: var(--main-dark);
}
.theysay-x2 h2 {
    text-align: center;
    color: var(--light);
}
.theysay-x2 .feaches-x2__description {
    font-size: 16px;
}
.theysay-x2__name {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: var(--s-10)
}
.theysay-x2 .feaches-x2__list.false .feaches-x2__item::before,
.theysay-x2 .feaches-x2__list.true .feaches-x2__item::before {
    background-color: var(--shadowed);
}
.theysay-x2 .feaches-x2__list.false .feaches-x2__item:hover::before,
.theysay-x2 .feaches-x2__list.true .feaches-x2__item:hover::before {
    background-color: var(--acc);
}









.foot-x2 {
    background-color: var(--bg-foo);
    color: var(--light);
    padding-block: var(--s-40) var(--s-30);
    margin-top: auto;
}

.foot-x2__top {
    padding-block: var(--s-30);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap;
    gap: var(--s-20);
}

.foot-x2__newsletter {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.foot-x2__newsletter-label {
    font-size: var(--s-15);
    font-weight: bold;
    text-transform: uppercase;
    color: var(--light);
    margin-right: var(--s-15);
}
@media (max-width: 500px) {
    .foot-x2__newsletter-label {
        margin-bottom: var(--s-10);
    }
}
@media (max-width: 550px) {
    body.rtl .foot-x2__newsletter-label {
        margin-left: var(--s-15);
        margin-right: 0;
    }
}
.foot-x2__newsletter input[type="email"] {
    padding: var(--s-10) var(--s-15);
    border: 1px solid var(--light);
    border-radius: var(--s-3);
    background-color: transparent;
    color: var(--light);
    font-size: var(--s-15);
    outline: none;
    transition: border-color var(--trs);
}
@media (max-width: 500px) {
    .foot-x2__newsletter input[type="email"] {
        width: 50%;
    }
}

.foot-x2__newsletter input[type="email"]::placeholder {
    color: var(--light);
}

.foot-x2__newsletter input[type="email"]:focus {
    border-color: var(--acc);
}

.foot-x2__newsletter button {
    padding: var(--s-10) var(--s-20);
    background-color: var(--acc);
    color: var(--light);
    border: 1px solid var(--acc);
    font-size: var(--s-15);
    font-weight: 700;
    cursor: pointer;
    transition: background-color var(--trs);

}

.foot-x2__newsletter button:hover {
    background-color: color-mix(in srgb, var(--acc) 80%, var(--main-dark));
}

.foot-x2__address {
    font-size: var(--s-15);
    color: var(--light);
    text-align: right;
    line-height: 1.5;
}

@media (max-width: 768px) {
    .foot-x2__top {
        flex-direction: column;
        align-items: flex-start;
    }
    .foot-x2__address {
        text-align: left;
        margin-top: var(--s-20);
    }
}

.foot-x2__middle {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--s-30);
    padding-block: var(--s-40);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

@media (max-width: 992px) {
    .foot-x2__middle {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .foot-x2__middle {
        grid-template-columns: 1fr;
    }
}

.foot-x2__widget-title {
    font-size: var(--s-20);
    color: var(--light);
    margin-bottom: var(--s-20);
    text-transform: capitalize;
    position: relative;
}

.foot-x2__widget-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -5px;
    width: var(--s-40);
    height: 2px;
    background-color: var(--acc);
}
body.rtl .foot-x2__widget-title::after {
    display: none;
}

.foot-x2__about-logo {
    margin-bottom: var(--s-20);
    height: var(--s-50);
    display: flex;
    align-items: center;
}
.foot-x2__about-logo img {
    max-height: 100%;
    width: auto;
    filter: brightness(1) invert(1); 
}

.foot-x2__text {
    font-size: var(--s-15);
    color: var(--light);
    line-height: 1.6;
}

.foot-x2__recent-posts-list,
.foot-x2__links-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.foot-x2__recent-posts-item,
.foot-x2__links-item {
    margin-bottom: var(--s-10);
}

.foot-x2__recent-posts-link,
.foot-x2__links-link {
    color: var(--light);
    font-size: var(--s-15);
    transition: color var(--trs);
    display: block;
    position: relative;
    padding-left: var(--s-15);
}
.foot-x2__recent-posts-link::before,
.foot-x2__links-link::before {
    content: '—';
    position: absolute;
    left: 0;
    color: var(--acc);
}
body.rtl .foot-x2__recent-posts-link::before, body.rtl .foot-x2__links-link::before {
    display: none;
}

.foot-x2__recent-posts-link:hover,
.foot-x2__links-link:hover {
    color: var(--shadowed);
}

.foot-x2__single-image-wrapper {
    width: 100%;
    height: 180px;
    overflow: hidden;
    border-radius: var(--s-3);
}

.foot-x2__single-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.foot-x2__bottom {
    padding-block: var(--s-20);
    text-align: center;
    font-size: var(--s-15);
    color: var(--shadowed);
}

.foot-x2__newsletter-form {
    display: flex;
}


.foot-partnersBlock {
    display: none;
}
.foot-x2__partners {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--s-10);
}
.foot-x2__partners-item {
    height: var(--s-40);
}
.foot-x2__partners-item img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.foot-x2:not(:has(.foot-mapBlock)) .foot-partnersBlock {
    display: block;
}
</style>
    
<style>
.foot-x2__social { display: flex; gap: 12px; justify-content: center; margin-top: 14px; }
.foot-x2__social a { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: var(--light); color: var(--bg-foo); transition: var(--trs); }
.foot-x2__social a:hover { background: var(--acc); color: #fff; }
.foot-x2__social svg { width: 17px; height: 17px; }
.foot-x2__address a { color: inherit; }
</style>
</head>
<body class="ltr">
    <style>#consent-banner {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 320px;
  max-width: 90%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 20px;
  box-sizing: border-box;
  border-radius: 0 8px 0 0;
  box-shadow: 0 -2px 10px rgba(0,0,0,0.2);
  z-index: 99999;
  display: none;
}
#consent-banner p {
  margin: 0 0 15px 0;
  font-size: 14px;
  line-height: 1.4;
}
#consent-banner a {
  color: #ffd700;
  text-decoration: underline;
}
#consent-banner .btn-group {
  display: flex;
  gap: 10px;
}
#consent-banner button {
  flex: 1;
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  font-size: 14px;
  cursor: pointer;
  transition: opacity 0.2s;
}
#consent-banner button:hover {
  opacity: 0.9;
}
#consent-banner .accept-btn {
  background: #fff;
  color: #667eea;
  font-weight: bold;
}
#consent-banner .decline-btn {
  background: transparent;
  color: #fff;
  border: 1px solid #fff;
}
@media (max-width: 480px) {
  #consent-banner {
    width: 100%;
    border-radius: 0;
  }
}</style>
<div id="consent-banner">
  <p>We use cookies to improve your experience. By continuing, you agree to our <a href="cookies.html">Cookie Policy</a>.</p>
  <div class="btn-group">
    <button class="accept-btn" data-action="accept">Accept</button>
    <button class="decline-btn" data-action="decline">Decline</button>
  </div>
</div>
<script>(function() {
  const banner = document.getElementById('consent-banner');
  const storageKey = 'cookieConsent';
  const savedChoice = localStorage.getItem(storageKey);
  
  if (!savedChoice) {
    banner.style.display = 'block';
  }
  
  banner.addEventListener('click', function(e) {
    if (e.target.tagName === 'BUTTON') {
      const action = e.target.getAttribute('data-action');
      localStorage.setItem(storageKey, action);
      banner.style.display = 'none';
    }
  });
})();</script>
<header class="masthead-x2">
    <div class="container masthead-inner-x2">
        <a href="./" class="site-logo-x2">
            <img src="logo-white.png" alt="logo">
            <span class="hov">dobing</span>
        </a>
        <div class="burger-icon-x2" id="burgerToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <div class="mobile-nav-overlay-x2" id="mobileOverlay"></div>
    <nav class="mobile-nav-x2" id="mobileNav">
        <button class="mobile-nav-close-x2" id="mobileCloseButton">X</button>
        <ul class="mobile-nav-x2-list">
            <li class="mobile-nav-x2-item"><a href="./" class="mobile-nav-x2-link">Home</a></li>
            <li class="mobile-nav-x2-item"><a href="./#weare" class="mobile-nav-x2-link">About us</a></li>
            <li class="mobile-nav-x2-item"><a href="./#servs" class="mobile-nav-x2-link">Our Services</a></li>

            <li class="mobile-nav-x2-item"><a href="./#worker" class="mobile-nav-x2-link">Our People</a></li>
           
        </ul>
    </nav>
</header>
<main>
    <section class="banner-x2 true" id="start">
        <div class="container">
            <div class="banner-x2__flex">
                <div class="banner-x2__flex-one first">
                    <h1 class="t-h1">dobing</h1>
                    <div>Nourish Your Body With dobing Healthy Foods</div>
                    <a href="./#weare" class="rand-btn my-rand-btn-4">
                        <span>Read More</span>
                    </a>
                </div>
                <div class="banner-x2__flex-one second__row-reverse zwei">
                    <div class="banner-x2__flex-right">
                        <div class="t-h1">Who We Are</div>
                        <div class="banner-x2__subtext">dobing started as a small local cooperative bringing fresh organic vegetables to neighborhood families.</div>
             
                        <div class="banner-x2__flex-right-contacts">
                            <a href="tel:075-553-031" class="banner-x2__flex-right-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="var(--light)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14.05 6C15.0268 6.19057 15.9244 6.66826 16.6281 7.37194C17.3318 8.07561 17.8095 8.97326 18 9.95M14.05 2C16.0793 2.22544 17.9716 3.13417 19.4163 4.57701C20.8609 6.01984 21.7721 7.91101 22 9.94M18.5 21C9.93959 21 3 14.0604 3 5.5C3 5.11378 3.01413 4.73086 3.04189 4.35173C3.07375 3.91662 3.08968 3.69907 3.2037 3.50103C3.29814 3.33701 3.4655 3.18146 3.63598 3.09925C3.84181 3 4.08188 3 4.56201 3H7.37932C7.78308 3 7.98496 3 8.15802 3.06645C8.31089 3.12515 8.44701 3.22049 8.55442 3.3441C8.67601 3.48403 8.745 3.67376 8.88299 4.05321L10.0491 7.26005C10.2096 7.70153 10.2899 7.92227 10.2763 8.1317C10.2643 8.31637 10.2012 8.49408 10.0942 8.64506C9.97286 8.81628 9.77145 8.93713 9.36863 9.17882L8 10C9.2019 12.6489 11.3501 14.7999 14 16L14.8212 14.6314C15.0629 14.2285 15.1837 14.0271 15.3549 13.9058C15.5059 13.7988 15.6836 13.7357 15.8683 13.7237C16.0777 13.7101 16.2985 13.7904 16.74 13.9509L19.9468 15.117C20.3262 15.255 20.516 15.324 20.6559 15.4456C20.7795 15.553 20.8749 15.6891 20.9335 15.842C21 16.015 21 16.2169 21 16.6207V19.438C21 19.9181 21 20.1582 20.9007 20.364C20.8185 20.5345 20.663 20.7019 20.499 20.7963C20.3009 20.9103 20.0834 20.9262 19.6483 20.9581C19.2691 20.9859 18.8862 21 18.5 21Z" stroke="var(--light)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg></a>
                           <a href="mailto:dobing_order@gmail.com" class="banner-x2__flex-right-icon"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="var(--light)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M15 18L17 20L21 16M11 19H6.2C5.0799 19 4.51984 19 4.09202 18.782C3.71569 18.5903 3.40973 18.2843 3.21799 17.908C3 17.4802 3 16.9201 3 15.8V8.2C3 7.0799 3 6.51984 3.21799 6.09202C3.40973 5.71569 3.71569 5.40973 4.09202 5.21799C4.51984 5 5.0799 5 6.2 5H17.8C18.9201 5 19.4802 5 19.908 5.21799C20.2843 5.40973 20.5903 5.71569 20.782 6.09202C21 6.51984 21 7.0799 21 8.2V12M20.6067 8.26229L15.5499 11.6335C14.2669 12.4888 13.6254 12.9165 12.932 13.0827C12.3192 13.2295 11.6804 13.2295 11.0677 13.0827C10.3743 12.9165 9.73279 12.4888 8.44975 11.6335L3.14746 8.09863" stroke="var(--light)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg></a>
                            <a href="./#contactData" class="banner-x2__flex-right-icon"><svg viewBox="-4 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:sketch="http://www.bohemiancoding.com/sketch/ns" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <desc>Created with Sketch Beta.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" sketch:type="MSPage"> <g id="Icon-Set" sketch:type="MSLayerGroup" transform="translate(-104.000000, -411.000000)" fill="var(--light)"> <path d="M116,426 C114.343,426 113,424.657 113,423 C113,421.343 114.343,420 116,420 C117.657,420 119,421.343 119,423 C119,424.657 117.657,426 116,426 L116,426 Z M116,418 C113.239,418 111,420.238 111,423 C111,425.762 113.239,428 116,428 C118.761,428 121,425.762 121,423 C121,420.238 118.761,418 116,418 L116,418 Z M116,440 C114.337,440.009 106,427.181 106,423 C106,417.478 110.477,413 116,413 C121.523,413 126,417.478 126,423 C126,427.125 117.637,440.009 116,440 L116,440 Z M116,411 C109.373,411 104,416.373 104,423 C104,428.018 114.005,443.011 116,443 C117.964,443.011 128,427.95 128,423 C128,416.373 122.627,411 116,411 L116,411 Z" id="location" sketch:type="MSShapeGroup"> </path> </g> </g> </g></svg></a>
                            <a href="./#weare" class="banner-x2__flex-right-icon">
                                <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" stroke-width="3" stroke="var(--light)" fill="none"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><line x1="32.13" y1="17" x2="32.13" y2="16.33" stroke-linecap="round"></line><polyline points="32.13 44.76 32.13 24.33 27.86 24.33" stroke-linecap="round"></polyline><circle cx="32.06" cy="31.46" r="24.25" stroke-linecap="round"></circle><line x1="24.02" y1="45.22" x2="40.23" y2="45.22" stroke-linecap="round"></line></g></svg>
                            </a>
                        </div>
            
                    </div>
                    <div class="banner-x2__rand">
                        <div class="banner-x2__rand-border">
                            <div class="banner-x2__rand-sub">
                                <div class="t-h1">Who We Are</div>
                                <div class="banner-x2__subtext">dobing started as a small local cooperative bringing fresh organic vegetables to neighborhood families.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-filterum-overlay{
		margin: 0px;
		padding: 0px;
		font-family: 'Sora', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 306px 0px;
	}
	.bodyClass1-filterum-overlay{
		background: #fcfcfc;
		color: #000000;
	}
	.bodyClass2-filterum-overlay{
		background: #f3f4ed;
		color: #fff;
	}
	.bodyClass3-filterum-overlay{
		background: #fff;
		color: #111;
	}
	.wrapage-block-filterum-overlay{
		background-size: 100%;
		width: 100%;
	}
	.box_main-filterum-overlay{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-filterum-overlay h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-filterum-overlay p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-filterum-overlay{
		text-align: start;
	}
	.mainBlock-filterum-overlay ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-filterum-overlay ul>li span{
		font-weight: bold;
	}
	.mainBlock-filterum-overlay{
		max-width: 841px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 15px;
	}
	.mainBlock-filterum-overlay .cBlock-filterum-overlay{
		text-align: start;
	}

	.bodyClass3-filterum-overlay .mainBlock-filterum-overlay{
		background: none;
		border-top: 2px dotted #f3f4ed;
		border-bottom: 2px dotted #f3f4ed;
	}
	.bodyClass2-filterum-overlay .mainBlock-filterum-overlay{
		background: #272121;
		color: #fff !important;
		box-shadow: 0px 0px 15px #272121;
	}
	.bodyClass2-filterum-overlay .mainBlock-filterum-overlay p{
		color: #fff !important;
	}
	.bodyClass1-filterum-overlay .mainBlock-filterum-overlay{
		background: #FECFC6;
		color: #000000;
		border-left: 4px solid #342056;
	}
	.bodyClass1-filterum-overlay .mainBlock-filterum-overlay p{
		color: #000000 !important;
	}
	.order-filterum-overlay{
		font-size: 19px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-filterum-overlay p{
			padding: 0px 15px;
		  }
		  .box_main-filterum-overlay h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-filterum-overlay{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-filterum-overlay{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-filterum-overlay" id="mainWrapp-filterum-overlay">


	<div class="wrapage-block-filterum-overlay">
		<div class="box_main-filterum-overlay">
			<div class="mainBlock-filterum-overlay">
				<p>Greetings and welcome to our vibrant community!</p>
<p>What Comes Next?</p>
<p>You're on the verge of receiving a verification email. Please take a moment to inspect your inbox (and peek into the 'Spam' or 'Junk' folders should it seem missing).</p>
<p>Our forthcoming newsletters will be brimming with the freshest updates, special deals, upcoming events, and member-only exclusives.</p>
<p>Should queries or insights arise, we're only a message away. Your input is highly valued and always welcomed.</p>
<p>A Helpful Hint:</p>
<p>Consider adding our email to your contacts; this ensures our future communications grace your inbox directly, bypassing the 'Spam' or 'Promotions' folders.<br>
We're thrilled to count you among us! Brace for a trove of engaging and beneficial content ahead.</p>
<p class="cBlock-filterum-overlay">With our warmest regards!</p>
			</div>
		</div>
	</div>


</div>



<footer class="foot-x2" id="contactData">
    <div class="container">
        <div class="foot-x2__top">
            <form class="foot-x2__newsletter" action="subscribe.php" method="post">
                <span class="foot-x2__newsletter-label">Newsletter 10% discount</span>
                <div class="foot-x2__newsletter-form">
                    <input type="email" placeholder="Email Address" required>
                    <button type="submit">Send</button>
                </div>
            </form>
            
            <div class="foot-x2__address">
                <div>3515 | Northwest 67th Street | 98117 | Seattle | United States</div>
                <div><a href="mailto:dobing_order@gmail.com">dobing_order@gmail.com</a></div>
                <div><a href="tel:075-553-031">075-553-031</a></div>
            </div>
            
        </div>
        <div class="foot-x2__middle">
            <div class="foot-x2__col">
                <h4 class="foot-x2__widget-title">dobing</h4>
                <a class="foot-x2__about-logo" href="./">
                    <img src="logo-white.png" alt="logo">
                </a>
                <div class="foot-x2__text">Pure nutrition for vibrant living.</div>
            </div>
            <div class="foot-x2__col">
                <h4 class="foot-x2__widget-title">Navigation</h4>
                <ul class="foot-x2__recent-posts-list">
                    <li class="foot-x2__recent-posts-item"><a href="policy.html" class="foot-x2__recent-posts-link">Privacy policy</a></li>
                    <li class="foot-x2__recent-posts-item"><a href="legal-disclaimer.html" class="foot-x2__recent-posts-link">Disclaimer</a></li>
                
                    <li class="foot-x2__recent-posts-item"><a href="terms.html" class="foot-x2__recent-posts-link">Terms & Conditions</a></li>
                    <li class="foot-x2__recent-posts-item"><a href="cookies.html" class="foot-x2__recent-posts-link">Cookie Policy</a></li>
                </ul>
            </div>
            <div class="foot-x2__col">
                <h4 class="foot-x2__widget-title">Menu</h4>
                <ul class="foot-x2__links-list">
                    <li class="foot-x2__links-item"><a href="./" class="foot-x2__links-link">Home</a></li>
                    <li class="foot-x2__links-item"><a href="./#weare" class="foot-x2__links-link">About us</a></li>
                    <li class="foot-x2__links-item"><a href="./#servs" class="foot-x2__links-link">Our Services</a></li>
                     <li class="foot-x2__links-item"><a href="./#worker" class="foot-x2__links-link">Our People</a></li>
                     <li class="foot-x2__links-item"><a href="./#blog" class="foot-x2__links-link">Blog</a></li> 
                </ul>
            </div>

        
        
        
            <div class="foot-x2__col foot-partnersBlock">
                <div class="foot-x2__partners">
                    <div class="foot-x2__partners-item">
                        <img src="files/img/abstract-geometric-emblem.png" alt="">
                    </div>
                    <div class="foot-x2__partners-item">
                        <img src="files/img/modern-poly-logo.png" alt="">
                    </div>
                    <div class="foot-x2__partners-item">
                        <img src="files/img/minimalist-shape-mark.png" alt="">
                    </div>
                    <div class="foot-x2__partners-item">
                        <img src="files/img/circular-abstract-icon.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="foot-x2__bottom">
            <span>Copyright© 2026</span>
            <a href="./">dobing</a>
            <div class="foot-x2__social">
                <a href="https://www.facebook.com/login/?next=https%3A%2F%2Fwww.facebook.com%2Fdobing" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg></a>
                <a href="https://www.instagram.com/accounts/login/?next=%2Fdobing%2F" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8C2.4 4 4 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zm0 1.6c-3.1 0-3.5 0-4.7.1-2.3.1-3.4 1.2-3.5 3.5-.1 1.2-.1 1.6-.1 4.6s0 3.5.1 4.7c.1 2.3 1.2 3.4 3.5 3.5 1.2.1 1.6.1 4.7.1s3.5 0 4.7-.1c2.3-.1 3.4-1.2 3.5-3.5.1-1.2.1-1.6.1-4.7s0-3.5-.1-4.7c-.1-2.3-1.2-3.4-3.5-3.5-1.2-.1-1.6-.1-4.7-.1zm0 2.8a5.4 5.4 0 1 1 0 10.8 5.4 5.4 0 0 1 0-10.8zm0 8.9a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zm5.6-9.1a1.3 1.3 0 1 1-2.6 0 1.3 1.3 0 0 1 2.6 0z"/></svg></a>
                <a href="https://x.com/i/flow/login?redirect_after_login=%2Fdobing" target="_blank" rel="noopener" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2H22l-7.6 8.7L23 22h-6.9l-5.4-7-6.1 7H1.5l8.1-9.3L1 2h7.1l4.9 6.4L18.9 2zm-1.2 18h1.9L7.6 3.9H5.6L17.7 20z"/></svg></a>
                <a href="https://www.youtube.com/signin?next=%2F%40dobing" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.9-.5-5.6c-.3-1-1.1-1.7-2-1.9C18.9 4 12 4 12 4s-6.9 0-8.5.5c-.9.3-1.7.9-2 1.9C1 8.1 1 12 1 12s0 3.9.5 5.6c.3 1 1.1 1.7 2 1.9 1.6.5 8.5.5 8.5.5s6.9 0 8.5-.5c.9-.3 1.7-.9 2-1.9.5-1.7.5-5.6.5-5.6zM9.8 15.5V8.5l6.2 3.5-6.2 3.5z"/></svg></a>
            </div>
        </div>
    </div>
</footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const burgerToggle = document.getElementById('burgerToggle');
            const mobileNav = document.getElementById('mobileNav');
            const mobileOverlay = document.getElementById('mobileOverlay');
            const mobileCloseButton = document.getElementById('mobileCloseButton');
            const body = document.body;

            function closeMobileMenu() {
                burgerToggle.classList.remove('active');
                mobileNav.classList.remove('active');
                mobileOverlay.classList.remove('active');
                body.classList.remove('no-scroll');
            }

            burgerToggle.addEventListener('click', () => {
                burgerToggle.classList.toggle('active');
                mobileNav.classList.toggle('active');
                mobileOverlay.classList.toggle('active');
                body.classList.toggle('no-scroll');
            });

            mobileOverlay.addEventListener('click', closeMobileMenu);
            mobileCloseButton.addEventListener('click', closeMobileMenu);
        });
    </script>

    



</body>
</html>
