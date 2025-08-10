@extends('website.layouts.main')

@section('content')

<style>


.contact-us-page h1 {
    color: #008978;
    font-size: 20px;
    background: linear-gradient(to bottom, #008978 40%, #65c4b8 60%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-size: 70px;
    font-weight: 900;
    font-family: 'Orbitron';
    font-weight: 700;
    text-align: center;
    padding-bottom: 25px;
}


.contact-wraper {
    background-color: #041820;
    box-shadow: 0 10px 60px 0 rgb(34 151 198);
    border-radius: 40px;
    padding: 70px 50px 70px;
    position: relative;
    /* margin-top: -150px; */
}

section.contact-us-page {
    padding: 120px 0 0;
}
.form-wraper .form-control {
    border: 1px solid #4aa497;
    border-radius: 8px;
    height: 60px;
    font-weight: 500;
    font-size: 16px;
    color: #000;
}
.contact-wraper .contact-form .form-group {
  margin-bottom: 30px;

}

/* .ovpr-dark:before, .ovpr-light:before, .ovpr-middle:before, .ovpr:before {
  background: #565acf;
  opacity: 0.9;
} */

.contact-info {
    padding: 50px 50px 30px;
    color: #fff;
    overflow: hidden;
    border-radius: 30px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin-left: 50px;
}

.ovbl-dark:before, .ovbl-light:before, .ovbl-middle:before, .ovgd-dark:before, .ovgd-light:before, .ovgd-middle:before, .ovpr-dark:before, .ovpr-light:before, .ovpr-middle:before, .ovpr:before, .ovwh-dark:before, .ovwh-light:before, .ovwh-middle:before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
}

.contact-info .info-inner .title {
  color: #fff;
  font-size: 24px;
  font-family: "Orbitron";
  font-weight: 700;
}


.contact-info {
    background-image: url('{{asset('public/website/images/banner-bg.jpg')}}');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    z-index: 1;
}

.contact-info .social-media {
  margin: 0 -3px;
}

.contact-info .social-media li {
  display: inline-block;
  padding: 0 3px;
}

.contact-info .icon-box .title {
  margin-bottom: 8px;
  border-bottom: 2px solid hsla(0,0%,100%,.2);
  padding-bottom: 2px;
  display: flex;
  align-items: center;
  text-transform: capitalize;
  font-size: 20px;
  font-weight: 600;
}

.contact-info .icon-box p {
  margin-bottom: 35px;
  font-size: 14px;
  /* font-family: "Orbitron"; */
  font-weight: bold;
}

.contact-info .info-inner {
  position: relative;
  z-index: 1;
}


.contact-info .social-media {
  margin: 0 -3px;
}

.contact-info .social-media li {
  display: inline-block;
  padding: 0 3px;
}

.contact-info .icon-box .title {
  margin-bottom: 8px;
  border-bottom: 2px solid hsla(0,0%,100%,.2);
  padding-bottom: 2px;
  display: flex;
  align-items: center;
  text-transform: capitalize;
  font-size: 20px;
  font-weight: 600;
}
.contact-info .social-media li a {
    color: #289edf;
    background-color: #fff;
}

.social-media li a {
  display: block;
  height: 40px;
  width: 40px;
  line-height: 40px;
  background-color:#1d9edf;
  color: #fff;
  text-align: center;
  border-radius: 8px;
  box-shadow: 0 10px 40px 0 rgba(31,34,120,.1);
  font-size: 16px;
  transition: all .5s;
}

.blog-banner{
    background-image: url('{{asset('public/website/images/banner-bg.jpg')}}');
    background-position: center;
    height: 800px;
    background-repeat: no-repeat;
    background-size: cover;


}

.blog-banner img {
    padding-top: 350px;
    width: 500px;
}

.submit-btn {
    background-image: url('{{asset('public/website/images/pay-btn.png')}}');
    background-position: center;
    background-size: cover;
    width: 269px;
    height: 90px;
    margin: auto;
    margin-top: 40px;
    text-align: center;
}

.submit-btn a {
    color: #000;
    text-align: center;
    font-weight: 900;
    font-size: 22px;
    font-family: Orbitron;
    /* line-height: 92px; */
    padding: 30px 80px;
}

.social-media i{
    font-size: 40px;
}

</style>
<section class="blog-banner contact-us-page-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 text-center mx-auto">
                <img src="{{asset('public/website/images/contact.png')}}" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>
<section class="contact-us-page">
    <div class="container">
   
        <div class="contact-wraper">
            
            <div class="row">
            <div class="col-md-12">
            <h1>Contact Us</h1>
            </div>
                <div class="col-lg-6 mb-3">
                    <form class="form-wraper contact-form ajax-form">
                        <div class="ajax-message"></div>
                        <div class="row">
                            <div class="form-group col-md-12"><input name="name" type="text" required="" class="form-control" placeholder="Your Name"></div>
                            <div class="form-group col-md-12"><input name="email" type="email" required="" class="form-control" placeholder="Email"></div>
                            <div class="form-group col-md-12"><input name="phone" type="text" required="" class="form-control" placeholder="Phone Numbers"></div>
                            
                            <div class="form-group col-md-12"><textarea name="message" required="" class="form-control" placeholder="Type Message"></textarea></div>
                            <div class="col-lg-12">
                             <div class="submit-btn">
                             <a name="submit" type="submit" value="Submit" class="">Submit</a>
                             </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 mb-3">
                    <div class="contact-info ovpr-dark">
                        <div class="info-inner">
                            <h4 class="title mb-3">Contact Us For Any Informations</h4>
                            <div class="icon-box">
                                <h6 class="title"><i class="ti-map-alt"></i>Location</h6>
                                <p>{{ $websiteContacts->location }}</p>
                            </div>
                            <div class="icon-box">
                                <h6 class="title"><i class="ti-id-badge"></i>Email &amp; Phone</h6><a class="text-white" href="/react/contact-us">{{ $websiteContacts->email }}</a>
                                <p>{{ $websiteContacts->phone }}</p>
                            </div>
                            <div class="icon-box">
                                <h6 class="title"><i class="ti-world"></i>Follow Us</h6>
                                <ul class="social-media">
                                    <li><a rel="noreferrer" target="_blank" href="{{ $websiteContacts->twitter }}"><i class="fab fa-twitter"></i></a></li>
                                    <li><a rel="noreferrer" target="_blank" href="{{ $websiteContacts->linkedin }}"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a rel="noreferrer" target="_blank" href="{{ $websiteContacts->instagram }}"><i class="fab fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection>